<?php

namespace Tests\Feature\Dashboard;

use App\Models\Company;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardShellTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_pages_use_the_devjobs_header_and_menu(): void
    {
        $user = User::factory()->create(['name' => 'Jane Doe', 'email' => 'jane@example.com']);

        $content = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('data-theme-toggle', $content);
        $this->assertStringContainsString('data-test="account-menu-button"', $content);
        $this->assertStringContainsString('Account menu for Jane Doe', $content);
        $this->assertStringContainsString('jane@example.com', $content);
        $this->assertStringContainsString('href="'.route('profile.edit').'"', $content);
        $this->assertStringContainsString('action="'.route('logout').'"', $content);
        $this->assertStringNotContainsString('data-test="account-icon-link"', $content, 'The guest links are replaced by the dashboard menu.');
        $this->assertMatchesRegularExpression('/href="'.preg_quote(route('dashboard'), '/').'"\s+wire:navigate\s+aria-current="page"/', $content);
    }

    public function test_forms_use_the_narrow_card_and_lists_the_wide_one(): void
    {
        $company = Company::factory()->ownedBy()->create();
        $job = JobListing::factory()->for($company)->create();
        $this->actingAs($company->user);

        $this->assertStringContainsString('max-w-182.5', $this->mainTag($this->get(route('dashboard.company'))->getContent()));
        $this->assertStringContainsString('max-w-182.5', $this->mainTag($this->get(route('dashboard.jobs.create'))->getContent()));
        $this->assertStringContainsString('max-w-182.5', $this->mainTag($this->get(route('dashboard.jobs.edit', $job))->getContent()));
        $this->assertStringNotContainsString('max-w-182.5', $this->mainTag($this->get(route('dashboard'))->getContent()));
        $this->assertStringNotContainsString('max-w-182.5', $this->mainTag($this->get(route('profile.edit'))->getContent()));
    }

    public function test_the_job_form_has_the_contract_select_and_text_areas(): void
    {
        $company = Company::factory()->ownedBy()->create();
        $this->actingAs($company->user);

        $this->get(route('dashboard.jobs.create'))
            ->assertOk()
            ->assertSee('<select', false)
            ->assertSee('id="field-contract"', false)
            ->assertSee('<option value="part_time">Part Time</option>', false)
            ->assertSee('id="field-requirementsItems"', false)
            ->assertSeeInOrder(['Requirements', 'What You Will Do']);
    }

    private function mainTag(string $content): string
    {
        preg_match('/<main\b[^>]*>/', $content, $match);

        return $match[0] ?? '';
    }
}
