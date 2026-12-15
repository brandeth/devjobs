<?php

namespace Tests\Feature;

use Tests\TestCase;

class SearchFiltersComponentTest extends TestCase
{
    public function test_it_renders_empty_fields_by_default(): void
    {
        $view = $this->blade('<x-search-filters action="/jobs" />');

        $view->assertSee('action="/jobs"', false)
            ->assertSee('value=""', false)
            ->assertSee('placeholder="Filter by title, companies, expertise…"', false)
            ->assertSee('placeholder="Filter by location…"', false)
            ->assertSeeText('Full Time Only')
            ->assertSee('Search');

        $this->assertFalse($this->isFullTimeChecked((string) $view));
    }

    public function test_it_has_the_tablet_labels(): void
    {
        $view = $this->blade('<x-search-filters />');

        $view->assertSee('data-short-placeholder="Filter by title…"', false)
            ->assertSee('Full Time<span class="md:max-lg:hidden"> Only</span>', false)
            ->assertSee('md:max-lg:px-3.5', false);
    }

    public function test_it_has_the_mobile_filter_dialog(): void
    {
        $html = (string) $this->blade('<x-search-filters />');

        $this->assertStringContainsString('aria-label="More filters"', $html);
        $this->assertStringContainsString('data-search-filters-open', $html);
        $this->assertSame(2, substr_count($html, 'type="submit"'), 'Expected the mobile icon button and the Search button.');

        // Location and full time live in the dialog, so each field exists only once.
        $dialog = substr($html, strpos($html, '<dialog'), strpos($html, '</dialog>') - strpos($html, '<dialog'));
        $this->assertStringContainsString('name="location"', $dialog);
        $this->assertStringContainsString('name="full_time"', $dialog);
        $this->assertStringContainsString('md:contents', $dialog);
        $this->assertSame(1, substr_count($html, 'name="location"'));
    }

    public function test_it_has_dark_mode_styles(): void
    {
        $view = $this->blade('<x-search-filters />');

        $view->assertSee('dark:bg-very-dark-blue', false)
            ->assertSee('dark:placeholder:text-white/50', false)
            ->assertSee('dark:bg-white/10', false);
    }

    public function test_it_uses_the_given_values(): void
    {
        $view = $this->blade('<x-search-filters title="Software Engineer" location="New York" :full-time="true" />');

        $view->assertSee('value="Software Engineer"', false)
            ->assertSee('value="New York"', false);

        $this->assertTrue($this->isFullTimeChecked((string) $view));
    }

    public function test_it_fills_the_fields_from_the_query_string(): void
    {
        $this->get('/?title=Engineer&location=Berlin&full_time=1');

        $view = $this->blade('<x-search-filters />');

        $view->assertSee('value="Engineer"', false)
            ->assertSee('value="Berlin"', false);

        $this->assertTrue($this->isFullTimeChecked((string) $view));
    }

    public function test_it_escapes_values(): void
    {
        $view = $this->blade('<x-search-filters title="&quot;><script>alert(1)</script>" />');

        $view->assertDontSee('<script>alert(1)</script>', false);
    }

    /** The checkbox's `checked` attribute, not the checked: classes. */
    private function isFullTimeChecked(string $html): bool
    {
        return (bool) preg_match('/name="full_time"\s+value="1"\s+checked\s/', $html);
    }
}
