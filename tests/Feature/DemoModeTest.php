<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['demo.enabled' => true, 'demo.max_accounts' => 500, 'demo.per_ip_per_hour' => 5, 'demo.max_jobs' => 10]);
    }

    public function test_try_the_demo_signs_in_to_a_new_demo_account_with_sample_content(): void
    {
        $this->post(route('demo.store'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status');

        $user = User::query()->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->isDemo());
        $this->assertTrue($user->hasVerifiedEmail());
        $this->assertStringEndsWith('@devjobs.invalid', $user->email, 'No email can be sent to a demo account.');
        $this->assertEqualsWithDelta(now()->addDay()->timestamp, $user->demo_expires_at?->timestamp, 5);
        $this->assertSame('Demo Studio', $user->company?->name);
        $this->assertSame(2, $user->company->jobListings()->count());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-test="demo-notice"', false)
            ->assertSee('Frontend Developer');
    }

    public function test_the_demo_only_starts_from_a_form(): void
    {
        $this->get('/demo')->assertMethodNotAllowed();
        $this->assertSame(0, User::query()->count());
    }

    public function test_the_demo_can_be_switched_off(): void
    {
        config(['demo.enabled' => false]);

        $this->post(route('demo.store'))->assertNotFound();
        $this->get(route('login'))->assertDontSee('data-test="demo-invite"', false);
    }

    public function test_the_login_page_offers_the_demo(): void
    {
        $this->get(route('login'))
            ->assertSee('data-test="demo-invite"', false)
            ->assertSee('action="'.route('demo.store').'"', false);
    }

    public function test_each_ip_address_can_start_a_few_demos_an_hour(): void
    {
        config(['demo.per_ip_per_hour' => 2]);

        foreach ([1, 2] as $attempt) {
            $this->post(route('demo.store'))->assertRedirect(route('dashboard'));
            $this->app['auth']->forgetGuards();
            $this->flushSession();
        }

        $this->post(route('demo.store'))->assertTooManyRequests();
        $this->assertSame(2, User::query()->count());
    }

    public function test_no_new_demos_start_once_the_cap_is_reached(): void
    {
        config(['demo.max_accounts' => 1]);
        User::factory()->demo()->create();

        $this->post(route('demo.store'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'The demo is busy right now. Please try again in a little while.');

        $this->assertGuest();
        $this->assertSame(1, User::query()->count());
    }

    public function test_demo_jobs_are_only_visible_to_their_own_account(): void
    {
        JobListing::factory()->for(Company::factory())->create(['title' => 'Seeded Job']);
        JobListing::factory()->for(Company::factory()->ownedBy())->create(['title' => 'Real Employer Job']);

        $demo = User::factory()->demo()->create();
        $demoJob = JobListing::factory()->for(Company::factory()->ownedBy($demo))->create(['title' => 'Private Demo Job']);

        // Guests and everyone else: not on the board, not in search, and a 404 page.
        $this->get(route('home'))->assertSee('Seeded Job')->assertSee('Real Employer Job')->assertDontSee('Private Demo Job');
        $this->get(route('home', ['title' => 'Demo']))->assertDontSee('Private Demo Job');
        $this->get(route('jobs.show', $demoJob))->assertNotFound();

        $this->actingAs(User::factory()->demo()->create())->get(route('jobs.show', $demoJob))->assertNotFound();
        $this->get(route('home'))->assertDontSee('Private Demo Job');

        // Its own account sees it on the board and on its page, marked as private.
        $this->actingAs($demo);
        $this->get(route('home'))->assertSee('Private Demo Job')->assertSee('Seeded Job');
        $this->get(route('jobs.show', $demoJob))->assertOk()->assertSee('data-test="private-job-notice"', false);

        $this->assertSame(['Private Demo Job', 'Real Employer Job', 'Seeded Job'], JobListing::query()->visibleTo($demo)->orderBy('title')->pluck('title')->all());
        $this->assertSame(['Real Employer Job', 'Seeded Job'], JobListing::query()->visibleTo(null)->orderBy('title')->pluck('title')->all());
    }

    public function test_real_employers_jobs_are_not_marked_private(): void
    {
        $job = JobListing::factory()->for(Company::factory()->ownedBy())->create();

        $this->get(route('jobs.show', $job))->assertOk()->assertDontSee('data-test="private-job-notice"', false);
    }

    public function test_demo_accounts_have_a_job_limit(): void
    {
        config(['demo.max_jobs' => 2]);
        $demo = User::factory()->demo()->create();
        JobListing::factory()->count(2)->for(Company::factory()->ownedBy($demo))->create();

        Livewire::actingAs($demo)
            ->test('pages::dashboard.job-form')
            ->assertRedirect(route('dashboard'));

        $this->assertSame('Demo accounts can have up to 2 jobs. Delete one to post another.', session('status'));
        $this->assertFalse($demo->can('create', JobListing::class));

        // Real accounts have no limit.
        $real = User::factory()->create();
        JobListing::factory()->count(2)->for(Company::factory()->ownedBy($real))->create();
        $this->assertTrue($real->can('create', JobListing::class));
    }

    public function test_demo_accounts_have_no_settings(): void
    {
        $this->actingAs(User::factory()->demo()->create());

        foreach (['profile.edit', 'appearance.edit', 'security.edit'] as $route) {
            $this->get(route($route))->assertRedirect(route('dashboard'));
        }

        $this->get(route('dashboard'))->assertDontSee('href="'.route('profile.edit').'"', false);
    }

    public function test_logging_out_deletes_the_demo_account_and_everything_in_it(): void
    {
        Storage::fake('public');
        $demo = User::factory()->demo()->create();
        $logo = UploadedFile::fake()->createWithContent('logo.png', 'png')->store(Company::LOGO_DIRECTORY, 'public');
        JobListing::factory()->for(Company::factory()->ownedBy($demo)->state(['logo' => $logo]))->create();

        $this->actingAs($demo)->post(route('logout'))->assertRedirect();

        $this->assertModelMissing($demo);
        $this->assertSame(0, Company::query()->count());
        $this->assertSame(0, JobListing::query()->count());
        Storage::disk('public')->assertMissing($logo);
    }

    public function test_logging_out_keeps_a_real_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'));

        $this->assertModelExists($user);
    }

    public function test_expired_demo_accounts_are_pruned(): void
    {
        Storage::fake('public');
        $expired = User::factory()->demo(now()->subMinute())->create();
        $logo = UploadedFile::fake()->createWithContent('logo.png', 'png')->store(Company::LOGO_DIRECTORY, 'public');
        JobListing::factory()->for(Company::factory()->ownedBy($expired)->state(['logo' => $logo]))->create();

        $active = User::factory()->demo()->create();
        $real = User::factory()->create();

        $this->artisan('model:prune', ['--model' => [User::class]])->assertSuccessful();

        $this->assertModelMissing($expired);
        Storage::disk('public')->assertMissing($logo);
        $this->assertModelExists($active);
        $this->assertModelExists($real);
    }
}
