<?php

namespace Tests\Feature\Dashboard;

use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class CompanyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get(route('dashboard.company'))->assertRedirect(route('login'));
    }

    public function test_a_user_can_set_up_their_company(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('dashboard.company'))->assertOk()->assertSee('Create company');

        Livewire::test('pages::dashboard.company')
            ->set('name', 'Scoot')
            ->set('website', 'scoot.example.com')
            ->set('logoBackground', '#e99210')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $company = $user->company()->firstOrFail();
        $this->assertSame('Scoot', $company->name);
        $this->assertSame('https://scoot.example.com', $company->website, 'A website without a scheme gets https://.');
        $this->assertSame('#E99210', $company->logo_background);
    }

    public function test_saving_again_updates_the_same_company(): void
    {
        $company = Company::factory()->ownedBy()->create(['name' => 'Old Name']);
        $this->actingAs($company->user);

        Livewire::test('pages::dashboard.company')
            ->assertSet('name', 'Old Name')
            ->set('name', 'New Name')
            ->call('save')
            ->assertHasNoErrors()
            ->assertNoRedirect();

        $this->assertSame('New Name', $company->refresh()->name);
        $this->assertSame(1, Company::query()->count());
    }

    public function test_the_company_fields_are_validated(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test('pages::dashboard.company')
            ->set('name', '')
            ->set('website', 'not a url')
            ->set('logoBackground', 'orange')
            ->call('save')
            ->assertHasErrors(['name' => 'required', 'website' => 'url', 'logoBackground' => 'regex']);

        $this->assertSame(0, Company::query()->count());
    }

    public function test_a_logo_can_be_uploaded_replaced_and_removed(): void
    {
        Storage::fake('public');
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        Livewire::test('pages::dashboard.company')
            ->set('logo', $this->png('logo.png'))
            ->call('save')
            ->assertHasNoErrors();

        $first = $company->refresh()->logo;
        $this->assertNotNull($first);
        $this->assertStringStartsWith(Company::LOGO_DIRECTORY.'/', $first);
        Storage::disk('public')->assertExists($first);
        $this->assertSame(Storage::disk('public')->url($first), $company->logo_url);

        Livewire::test('pages::dashboard.company')
            ->set('logo', $this->png('new.png'))
            ->call('save')
            ->assertHasNoErrors();

        $second = $company->refresh()->logo;
        $this->assertNotNull($second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        Livewire::test('pages::dashboard.company')
            ->set('removeLogo', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertNull($company->refresh()->logo);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_svg_and_non_image_logos_are_rejected(): void
    {
        Storage::fake('public');
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        Livewire::test('pages::dashboard.company')
            ->set('logo', UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml'))
            ->call('save')
            ->assertHasErrors('logo');

        Livewire::test('pages::dashboard.company')
            ->set('logo', UploadedFile::fake()->create('logo.pdf', 1, 'application/pdf'))
            ->call('save')
            ->assertHasErrors('logo');

        $this->assertNull($company->refresh()->logo);
    }

    public function test_an_uploaded_logo_shows_on_the_job_board(): void
    {
        $company = Company::factory()->create(['logo' => 'logos/scoot.png']);
        $job = $company->jobListings()->create(JobListing::factory()->raw(['company_id' => $company->id]));

        $url = Storage::disk('public')->url('logos/scoot.png');

        $this->get(route('home'))->assertOk()->assertSee('src="'.$url.'"', false);
        $this->get(route('jobs.show', $job))->assertOk()->assertSee('src="'.$url.'"', false);
    }

    /** A real 1×1 PNG, so the test doesn't need the GD extension. */
    private function png(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, (string) base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }
}
