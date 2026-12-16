<?php

namespace Tests\Feature\Dashboard;

use App\Enums\Contract;
use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JobManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('dashboard.jobs.create'))->assertRedirect(route('login'));
        $this->get(route('dashboard.jobs.edit', JobListing::factory()->create()))->assertRedirect(route('login'));
    }

    public function test_users_without_a_company_are_sent_to_set_one_up(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))->assertOk()->assertSee('Set up your company first');
        $this->get(route('dashboard.jobs.create'))->assertRedirect(route('dashboard.company'));
    }

    public function test_the_dashboard_lists_only_the_users_own_jobs(): void
    {
        $company = Company::factory()->ownedBy()->create();
        JobListing::factory()->for($company)->create(['title' => 'Our Job']);
        JobListing::factory()->create(['title' => 'Someone Elses Job']);

        $this->actingAs($company->user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Our Job')
            ->assertDontSee('Someone Elses Job')
            ->assertSee('Post a job');
    }

    public function test_a_user_can_post_a_job(): void
    {
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        $this->get(route('dashboard.jobs.create'))->assertOk();

        Livewire::test('pages::dashboard.job-form')
            ->set('title', 'Laravel Developer')
            ->set('location', 'Philippines')
            ->set('contract', Contract::PartTime->value)
            ->set('applyUrl', 'https://example.com/apply')
            ->set('description', 'Build things.')
            ->set('requirementsContent', 'You should know:')
            ->set('requirementsItems', "- PHP\n\n2. Laravel\n  Livewire  ")
            ->set('roleContent', 'You will:')
            ->set('roleItems', 'Ship features')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $job = $company->jobListings()->sole();
        $this->assertSame('Laravel Developer', $job->title);
        $this->assertSame(Contract::PartTime, $job->contract);
        $this->assertSame(['PHP', 'Laravel', 'Livewire'], $job->requirements['items'], 'Blank lines and list markers are dropped.');
        $this->assertSame(['content' => 'You will:', 'items' => ['Ship features']], $job->role);
        $this->assertTrue($job->posted_at->isToday());

        $this->get(route('home'))->assertSee('Laravel Developer');
    }

    public function test_job_fields_are_validated(): void
    {
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        Livewire::test('pages::dashboard.job-form')
            ->set('title', '')
            ->set('contract', 'internship')
            ->set('applyUrl', 'javascript:alert(1)')
            ->set('requirementsItems', implode("\n", range(1, 11)))
            ->call('save')
            ->assertHasErrors([
                'title' => 'required',
                'location' => 'required',
                'contract',
                'applyUrl' => 'url',
                'description' => 'required',
                'requirementsItems',
                'roleItems' => 'required',
            ]);

        $this->assertSame(0, JobListing::query()->count());
    }

    public function test_job_and_company_text_is_checked_against_the_blocklist(): void
    {
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        Livewire::test('pages::dashboard.job-form')
            ->set('title', 'Sh1t Developer')
            ->set('description', 'A fucking great team.')
            ->call('save')
            ->assertHasErrors(['title', 'description']);

        Livewire::test('pages::dashboard.company')
            ->set('name', 'Porn Inc')
            ->call('save')
            ->assertHasErrors(['name']);
    }

    public function test_a_user_can_edit_their_job(): void
    {
        $job = JobListing::factory()->for(Company::factory()->ownedBy())->create(['title' => 'Old Title']);
        $this->actingAs($job->company->user);

        $this->get(route('dashboard.jobs.edit', $job))->assertOk()->assertSee('Old Title');

        Livewire::test('pages::dashboard.job-form', ['job' => $job])
            ->assertSet('requirementsItems', implode("\n", $job->requirements['items']))
            ->set('title', 'New Title')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertSame('New Title', $job->refresh()->title);
    }

    public function test_a_user_cannot_edit_or_delete_another_companys_job(): void
    {
        $theirJob = JobListing::factory()->for(Company::factory()->ownedBy())->create();
        $seededJob = JobListing::factory()->create();
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        $this->get(route('dashboard.jobs.edit', $theirJob))->assertForbidden();
        $this->get(route('dashboard.jobs.edit', $seededJob))->assertForbidden();

        Livewire::test('pages::dashboard.jobs')->call('delete', $theirJob->id)->assertForbidden();

        $this->assertModelExists($theirJob);
    }

    public function test_a_user_can_delete_their_job(): void
    {
        $job = JobListing::factory()->for(Company::factory()->ownedBy())->create();
        $this->actingAs($job->company->user);

        Livewire::test('pages::dashboard.jobs')
            ->assertSee($job->title)
            ->call('delete', $job->id)
            ->assertDontSee($job->title);

        $this->assertModelMissing($job);
    }

    public function test_deleting_a_user_deletes_their_company_and_jobs(): void
    {
        $job = JobListing::factory()->for(Company::factory()->ownedBy())->create();

        $job->company->user->delete();

        $this->assertModelMissing($job);
        $this->assertModelMissing($job->company);
    }
}
