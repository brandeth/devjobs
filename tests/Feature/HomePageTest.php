<?php

namespace Tests\Feature;

use App\Enums\Contract;
use App\Models\Company;
use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    /** Jobs per Load More batch on the home page (pages::home). */
    private const PER_PAGE = 12;

    public function test_home_page_shows_the_header_search_and_first_page_of_jobs(): void
    {
        JobListing::factory()->count(self::PER_PAGE + 3)->create();
        JobListing::factory()->create(['title' => 'Newest Job', 'posted_at' => now()]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('devjobs')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('role="search"', false)
            ->assertSee('Newest Job')
            ->assertSee('Load More')
            ->assertSee('page=2', false);

        $this->assertSame(self::PER_PAGE, substr_count($response->getContent(), '<article'));
    }

    public function test_jobs_are_listed_newest_first(): void
    {
        JobListing::factory()->create(['title' => 'Last Week', 'posted_at' => now()->subWeek()]);
        JobListing::factory()->create(['title' => 'Today', 'posted_at' => now()]);
        JobListing::factory()->create(['title' => 'Yesterday', 'posted_at' => now()->subDay()]);

        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Today', 'Yesterday', 'Last Week']);
    }

    public function test_load_more_shows_the_remaining_jobs_and_then_disappears(): void
    {
        JobListing::factory()->count(self::PER_PAGE + 3)->create();

        $response = $this->get(route('home', ['page' => 2]));

        $response->assertOk()->assertDontSee('Load More');
        $this->assertSame(self::PER_PAGE + 3, substr_count($response->getContent(), '<article'));
    }

    public function test_exactly_one_page_of_jobs_has_no_load_more(): void
    {
        JobListing::factory()->count(self::PER_PAGE)->create();

        $this->get(route('home'))->assertOk()->assertDontSee('Load More');
    }

    public function test_jobs_are_filtered_by_title_or_company(): void
    {
        $scoot = Company::factory()->create(['name' => 'Scoot']);
        JobListing::factory()->for($scoot)->create(['title' => 'Senior Software Engineer']);
        JobListing::factory()->create(['title' => 'Scooter Mechanic']);
        JobListing::factory()->create(['title' => 'Haskell and PureScript Dev']);

        $response = $this->get(route('home', ['title' => 'scoot']));

        $response->assertOk()
            ->assertSee('Senior Software Engineer')
            ->assertSee('Scooter Mechanic')
            ->assertDontSee('Haskell and PureScript Dev')
            ->assertSee('value="scoot"', false);

        $this->assertSame(2, substr_count($response->getContent(), '<article'));
    }

    public function test_percent_and_underscore_in_a_search_are_matched_literally(): void
    {
        JobListing::factory()->create(['title' => 'C_Sharp Developer', 'location' => 'Remote']);
        JobListing::factory()->create(['title' => '100% Remote Engineer', 'location' => 'Worldwide']);
        JobListing::factory()->create(['title' => 'Haskell Developer', 'location' => 'Remote']);

        $underscore = $this->get(route('home', ['title' => '_']));
        $underscore->assertOk()->assertSee('C_Sharp Developer')->assertDontSee('Haskell Developer');
        $this->assertSame(1, substr_count($underscore->getContent(), '<article'));

        $percent = $this->get(route('home', ['title' => '%']));
        $percent->assertOk()->assertSee('100% Remote Engineer')->assertDontSee('Haskell Developer');
        $this->assertSame(1, substr_count($percent->getContent(), '<article'));

        $this->get(route('home', ['location' => '%']))->assertOk()->assertSee('No jobs match your search.');
        $this->get(route('home', ['title' => 'c_sharp']))->assertOk()->assertSee('C_Sharp Developer');
    }

    public function test_the_page_number_is_capped(): void
    {
        JobListing::factory()->count(3)->create();

        $response = $this->get(route('home', ['page' => 1_000_000]));

        $response->assertOk()->assertDontSee('Load More');
        $this->assertSame(3, substr_count($response->getContent(), '<article'));

        Livewire::withQueryParams(['page' => 1_000_000])
            ->test('pages::home')
            ->assertSet('page', 50)
            ->call('loadMore')
            ->assertSet('page', 50);
    }

    public function test_load_more_stops_at_the_last_allowed_page(): void
    {
        JobListing::factory()->count(50 * self::PER_PAGE + 1)->create();

        $this->get(route('home', ['page' => 49]))->assertOk()->assertSee('page=50', false);

        $response = $this->get(route('home', ['page' => 50]));
        $response->assertOk()->assertDontSee('Load More');
        $this->assertSame(50 * self::PER_PAGE, substr_count($response->getContent(), '<article'));
    }

    public function test_jobs_are_filtered_by_location_and_full_time(): void
    {
        JobListing::factory()->fullTime()->create(['title' => 'Senior Software Engineer', 'location' => 'United Kingdom']);
        JobListing::factory()->partTime()->create(['title' => 'Senior EJB Developer', 'location' => 'United Kingdom']);
        JobListing::factory()->fullTime()->create(['title' => 'iOS Engineer', 'location' => 'United States']);

        $response = $this->get(route('home', ['location' => 'united kingdom', 'full_time' => 1]));

        $response->assertOk()
            ->assertSee('Senior Software Engineer')
            ->assertDontSee('Senior EJB Developer')
            ->assertDontSee('iOS Engineer');
        $this->assertSame(1, substr_count($response->getContent(), '<article'));
    }

    public function test_cards_show_the_contract_label_and_link_to_their_job(): void
    {
        $job = JobListing::factory()->create(['contract' => Contract::PartTime]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Part Time')
            ->assertSee('href="'.route('jobs.show', $job).'"', false);
    }

    public function test_a_search_with_no_matches_shows_the_empty_message(): void
    {
        JobListing::factory()->create();

        $this->get(route('home', ['title' => 'nothing-matches-this']))
            ->assertOk()
            ->assertSee('No jobs match your search.')
            ->assertDontSee('Load More');
    }

    public function test_searching_applies_the_typed_filters_without_a_page_load(): void
    {
        JobListing::factory()->fullTime()->create(['title' => 'Laravel Developer', 'location' => 'Germany']);
        JobListing::factory()->partTime()->create(['title' => 'Laravel Intern', 'location' => 'Germany']);
        JobListing::factory()->create(['title' => 'iOS Engineer']);

        Livewire::withQueryParams(['page' => 2])
            ->test('pages::home')
            ->set('draft.title', ' laravel ')
            ->assertSet('title', '')
            ->set('draft.fullTime', true)
            ->call('search')
            ->assertSet('title', 'laravel')
            ->assertSet('fullTime', true)
            ->assertSet('page', 1)
            ->assertSee('Laravel Developer')
            ->assertDontSee('Laravel Intern')
            ->assertDontSee('iOS Engineer');
    }

    public function test_load_more_adds_the_next_batch_in_place(): void
    {
        JobListing::factory()->count(self::PER_PAGE + 2)->create();

        $component = Livewire::test('pages::home')->assertSee('Load More');
        $this->assertSame(self::PER_PAGE, substr_count($component->html(), '<article'));

        $component->call('loadMore')->assertSet('page', 2)->assertDontSee('Load More');
        $this->assertSame(self::PER_PAGE + 2, substr_count($component->html(), '<article'));
    }
}
