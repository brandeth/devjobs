<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteHeaderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_see_log_in_and_sign_up_links(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertSeeText('Log in')
            ->assertSeeText('Sign up')
            ->assertDontSee('href="'.route('dashboard').'"', false);
    }

    public function test_signed_in_users_see_a_dashboard_link_instead(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('dashboard').'"', false)
            ->assertDontSee('href="'.route('login').'"', false)
            ->assertDontSee('href="'.route('register').'"', false);
    }

    public function test_mobile_has_one_labelled_account_icon(): void
    {
        $guest = $this->get(route('home'))->getContent();
        $this->assertSame(1, substr_count($guest, 'data-test="account-icon-link"'));
        $this->assertMatchesRegularExpression('/href="'.preg_quote(route('login'), '/').'"[^>]*data-test="account-icon-link"[^>]*>\s*<span class="sr-only">\s*Log in\s*<\/span>/', $guest);

        $user = $this->actingAs(User::factory()->create())->get(route('home'))->getContent();
        $this->assertMatchesRegularExpression('/href="'.preg_quote(route('dashboard'), '/').'"[^>]*data-test="account-icon-link"[^>]*>\s*<span class="sr-only">\s*Dashboard\s*<\/span>/', $user);
    }

    public function test_the_job_page_header_has_the_links_too(): void
    {
        $this->get(route('jobs.show', JobListing::factory()->create()))
            ->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false);
    }
}
