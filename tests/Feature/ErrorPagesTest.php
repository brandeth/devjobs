<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.name' => 'devjobs']);
    }

    public function test_a_missing_job_shows_the_devjobs_404_page(): void
    {
        $content = $this->get('/jobs/999')
            ->assertNotFound()
            ->assertSee('<title>We couldn’t find that page | devjobs</title>', false)
            ->assertSee('data-test="error-page"', false)
            ->assertSee('href="'.url('/').'"', false)
            ->assertSee('Back to all jobs')
            ->assertSee('<meta name="robots" content="noindex" />', false)
            ->getContent();

        $this->assertStringContainsString('data-theme-toggle', $content);
        $this->assertStringNotContainsString('data-test="account-icon-link"', $content, 'Error pages leave out the account links.');
    }

    public function test_an_unknown_url_shows_the_404_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('We couldn’t find that page');
    }

    public function test_editing_someone_elses_job_shows_the_403_page(): void
    {
        $job = JobListing::factory()->for(Company::factory()->ownedBy())->create();
        $other = Company::factory()->ownedBy()->create();

        $this->actingAs($other->user)
            ->get(route('dashboard.jobs.edit', $job))
            ->assertForbidden()
            ->assertSee('You can’t open this page');
    }

    public function test_server_errors_show_the_500_page_when_debug_is_off(): void
    {
        config(['app.debug' => false]);

        $this->get(route('design-system.error', 500))
            ->assertStatus(500)
            ->assertSee('Something went wrong')
            ->assertSee('data-test="error-page"', false);
    }

    public function test_every_error_page_previews_with_its_status(): void
    {
        foreach ([401, 403, 404, 419, 429, 500, 503] as $code) {
            $this->get(route('design-system.error', $code))
                ->assertStatus($code)
                ->assertSee('data-test="error-page"', false)
                ->assertSee((string) $code);
        }

        $this->get(route('design-system.error', 401))->assertSee('href="'.route('login').'"', false);
    }

    public function test_other_codes_use_the_fallback_pages(): void
    {
        $this->view('errors.4xx', ['exception' => new HttpException(418)])
            ->assertSee('418')
            ->assertSee('This page isn’t available');

        $this->view('errors.5xx', ['exception' => new HttpException(502)])
            ->assertSee('502')
            ->assertSee('Something went wrong');
    }
}
