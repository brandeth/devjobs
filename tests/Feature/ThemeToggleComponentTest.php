<?php

namespace Tests\Feature;

use Tests\TestCase;

class ThemeToggleComponentTest extends TestCase
{
    public function test_it_renders_an_accessible_switch(): void
    {
        $view = $this->blade('<x-theme-toggle />');

        $view->assertSee('type="button"', false)
            ->assertSee('role="switch"', false)
            ->assertSee('aria-checked="false"', false)
            ->assertSee('aria-label="Dark mode"', false)
            ->assertSee('dark:translate-x-5.5', false);
    }

    public function test_it_outputs_its_script_only_once(): void
    {
        $html = (string) $this->blade('<x-theme-toggle /><x-theme-toggle />');

        $this->assertSame(2, preg_match_all('/<button[^>]*\\bdata-theme-toggle\\b/', $html));
        $this->assertSame(1, substr_count($html, '<script>'));
    }

    public function test_it_merges_extra_classes(): void
    {
        $this->blade('<x-theme-toggle class="ml-auto" />')
            ->assertSee('ml-auto', false);
    }
}
