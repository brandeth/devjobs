<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignSystemPageTest extends TestCase
{
    public function test_design_system_page_shows_tokens_and_components(): void
    {
        $response = $this->get(route('design-system'));

        $response->assertOk()
            ->assertSee('Colors')
            ->assertSee('#5964E0')
            ->assertSee('text-preset-1')
            ->assertSee('rounded-5xl')
            ->assertSee('Senior Software Engineer')
            ->assertSee('No jobs match your search.');

        $this->assertSame(
            11,
            substr_count($response->getContent(), '<article'),
            'Expected 5 standalone cards and 6 cards in the listing grid.',
        );
    }

    public function test_design_system_page_has_a_theme_toggle_and_dark_cards(): void
    {
        $response = $this->get(route('design-system'));

        $this->assertSame(3, preg_match_all('/<button[^>]*\\bdata-theme-toggle\\b/', $response->getContent()), 'Expected the header toggle, the showcase toggle and the site header showcase.');

        $response->assertOk()
            ->assertSee('role="switch"', false)
            ->assertSee('dark:bg-very-dark-blue', false)
            ->assertSee('dark:text-white', false);
    }

    public function test_design_system_page_shows_the_search_filter_states(): void
    {
        $content = $this->get(route('design-system'))->assertOk()->getContent();

        $this->assertSame(4, substr_count($content, 'role="search"'));
        $this->assertStringContainsString('value="Software Engineer"', $content);
        $this->assertStringContainsString('value="New York"', $content);
    }

    public function test_design_system_page_shows_the_company_logo_and_site_header(): void
    {
        $this->get(route('design-system'))
            ->assertOk()
            ->assertSee('&lt;x-company-logo&gt;', false)
            ->assertSee('&lt;x-site-header&gt;', false)
            ->assertSee('id="company-logo"', false)
            ->assertSee('id="site-header"', false);
    }
}
