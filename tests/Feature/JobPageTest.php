<?php

namespace Tests\Feature;

use App\Enums\Contract;
use App\Models\Company;
use App\Models\JobListing;
use Database\Seeders\JobListingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_page_shows_the_company_job_and_apply_bar(): void
    {
        $company = Company::factory()->create([
            'name' => 'Scoot',
            'website' => 'https://example.com/scoot',
            'logo_background' => '#E99210',
        ]);
        $job = JobListing::factory()->for($company)->fullTime()->create([
            'title' => 'Senior Software Engineer',
            'location' => 'United Kingdom',
        ]);

        $response = $this->get(route('jobs.show', $job));

        $response->assertOk()
            ->assertSee('Senior Software Engineer at Scoot', false)
            ->assertSee('example.com/scoot')
            ->assertSee('href="https://example.com/scoot"', false)
            ->assertSee('Company Site')
            ->assertSee('United Kingdom')
            ->assertSee('Full Time')
            ->assertSee($job->requirements['items'][0])
            ->assertSee($job->role['items'][0])
            ->assertSeeInOrder(['Requirements', 'What You Will Do'])
            ->assertSee('data-theme-toggle', false);

        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, '<h1'));
        $this->assertSame(2, substr_count($content, 'href="https://example.com/scoot/apply"'), 'Expected Apply Now in the job header and the apply bar.');
        $this->assertSame(8, substr_count($content, '<li class="relative pl-9">'), 'Expected 4 requirements and 4 responsibilities.');
    }

    public function test_unknown_jobs_are_not_found(): void
    {
        $this->get('/jobs/999')->assertNotFound();
        $this->get('/jobs/scoot')->assertNotFound();
    }

    public function test_company_logo_letter_is_dark_on_a_light_brand_color(): void
    {
        $this->blade('<x-company-logo company="Coffeeroasters" background="#F2DECB" />')
            ->assertSee('text-very-dark-blue', false)
            ->assertDontSee('text-white', false)
            ->assertSee('>C<', false);

        $this->blade('<x-company-logo company="Scoot" background="#E99210" />')
            ->assertSee('text-white', false);
    }

    public function test_the_job_page_logo_is_doubled_on_its_large_tile_only(): void
    {
        $company = Company::factory()->create(['logo' => '/images/logos/scoot.svg']);
        $job = JobListing::factory()->for($company)->create();

        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('<img src="/images/logos/scoot.svg" alt="" class="max-h-[80%] max-w-[80%] md:max-h-[40%] md:max-w-[40%] md:scale-200"', false);

        $this->blade('<x-company-logo company="Scoot" logo="/images/logos/scoot.svg" />')
            ->assertSee('class="max-h-[80%] max-w-[80%]"', false)
            ->assertDontSee('scale-200', false);
    }

    public function test_seeder_adds_the_designs_jobs_and_can_run_again(): void
    {
        $this->seed(JobListingSeeder::class);
        $this->seed(JobListingSeeder::class);

        $this->assertSame(12, Company::query()->count());
        $this->assertSame(15, JobListing::query()->count());

        $job = JobListing::query()->with('company')->latest('posted_at')->firstOrFail();
        $this->assertSame('Senior Software Engineer', $job->title);
        $this->assertSame('Scoot', $job->company->name);
        $this->assertSame(Contract::FullTime, $job->contract);
        $this->assertSame('https://example.com/scoot/apply', $job->apply_url);
    }
}
