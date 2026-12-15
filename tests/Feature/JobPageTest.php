<?php

namespace Tests\Feature;

use Tests\TestCase;

class JobPageTest extends TestCase
{
    public function test_job_page_shows_the_company_job_and_apply_bar(): void
    {
        $response = $this->get(route('jobs.show', 1));

        $response->assertOk()
            ->assertSee('<title>', false)
            ->assertSee('Senior Software Engineer at Scoot', false)
            ->assertSee('Scoot')
            ->assertSee('example.com/scoot')
            ->assertSee('href="https://example.com/scoot"', false)
            ->assertSee('Company Site')
            ->assertSee('United Kingdom')
            ->assertSee('Full Time')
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

    public function test_home_page_cards_link_to_their_job(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('jobs.show', 1).'"', false)
            ->assertSee('href="'.route('jobs.show', 12).'"', false);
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
}
