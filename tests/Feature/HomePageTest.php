<?php

namespace Tests\Feature;

use App\Http\Controllers\HomeController;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_shows_the_header_search_and_first_page_of_jobs(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('devjobs')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('role="search"', false)
            ->assertSee('Senior Software Engineer')
            ->assertSee('Load More')
            ->assertSee('page=2', false);

        $this->assertSame(HomeController::PER_PAGE, substr_count($response->getContent(), '<article'));
    }

    public function test_load_more_shows_the_remaining_jobs_and_then_disappears(): void
    {
        $response = $this->get(route('home', ['page' => 2]));

        $response->assertOk()->assertDontSee('Load More');
        $this->assertGreaterThan(HomeController::PER_PAGE, substr_count($response->getContent(), '<article'));
    }

    public function test_jobs_are_filtered_by_title_or_company(): void
    {
        $response = $this->get(route('home', ['title' => 'scoot']));

        $response->assertOk()
            ->assertSee('Senior Software Engineer')
            ->assertSee('Senior Frontend Engineer')
            ->assertDontSee('Haskell and PureScript Dev')
            ->assertSee('value="scoot"', false);

        $this->assertSame(2, substr_count($response->getContent(), '<article'));
    }

    public function test_jobs_are_filtered_by_location_and_full_time(): void
    {
        $response = $this->get(route('home', ['location' => 'united kingdom', 'full_time' => 1]));

        $response->assertOk()->assertSee('Senior Software Engineer')->assertDontSee('Senior EJB Developer');
        $this->assertSame(1, substr_count($response->getContent(), '<article'));
    }

    public function test_a_search_with_no_matches_shows_the_empty_message(): void
    {
        $this->get(route('home', ['title' => 'nothing-matches-this']))
            ->assertOk()
            ->assertSee('No jobs match your search.')
            ->assertDontSee('Load More');
    }
}
