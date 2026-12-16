<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageHeadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.name' => 'devjobs']);
    }

    public function test_the_home_page_title_names_the_site(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>devjobs | Find developer jobs</title>', false)
            ->assertSee('<meta name="description" content="Find your next developer job, or post jobs for your company, on devjobs." />', false);
    }

    public function test_page_titles_lead_with_the_page_name(): void
    {
        $this->get(route('login'))->assertSee('<title>Log in | devjobs</title>', false);
        $this->get(route('register'))->assertSee('<title>Sign up | devjobs</title>', false);

        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        $this->get(route('dashboard'))->assertSee('<title>Your jobs | devjobs</title>', false);
        $this->get(route('dashboard.company'))->assertSee('<title>Company | devjobs</title>', false);
        $this->get(route('dashboard.jobs.create'))->assertSee('<title>Post a job | devjobs</title>', false);
        $this->get(route('profile.edit'))->assertSee('<title>Profile settings | devjobs</title>', false);
    }

    public function test_the_job_page_title_and_description_come_from_the_job(): void
    {
        $company = Company::factory()->create(['name' => 'Scoot']);
        $job = JobListing::factory()->for($company)->create([
            'title' => 'Senior Software Engineer',
            'description' => str_repeat('Scoot is hiring. ', 20),
        ]);

        $content = $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('<title>Senior Software Engineer at Scoot | devjobs</title>', false)
            ->getContent();

        $this->assertMatchesRegularExpression('/<meta name="description" content="Scoot is hiring\. [^"]{100,160}\.\.\." \/>/', $content, 'Long descriptions are cut to a search-snippet length.');
    }

    public function test_every_page_links_the_devjobs_icons(): void
    {
        $this->get(route('home'))
            ->assertSee('<link rel="icon" href="/favicon.ico" sizes="32x32">', false)
            ->assertSee('<link rel="icon" href="/favicon.svg" type="image/svg+xml">', false)
            ->assertSee('<link rel="apple-touch-icon" href="/apple-touch-icon.png">', false)
            ->assertSee('<meta name="theme-color" content="#5964E0" />', false);

        foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png'] as $icon) {
            $this->assertFileExists(public_path($icon));
        }

        $this->assertStringContainsString('fill="#5964E0"', (string) file_get_contents(public_path('favicon.svg')));
    }
}
