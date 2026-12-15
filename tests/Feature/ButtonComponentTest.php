<?php

namespace Tests\Feature;

use Illuminate\View\ViewException;
use Tests\TestCase;

class ButtonComponentTest extends TestCase
{
    public function test_it_renders_a_primary_button_by_default(): void
    {
        $view = $this->blade('<x-button>Load More</x-button>');

        $view->assertSee('<button', false)
            ->assertSee('type="button"', false)
            ->assertSee('bg-violet px-8 py-3 text-white hover:bg-light-violet', false)
            ->assertSee('Load More');
    }

    public function test_it_keeps_a_given_type(): void
    {
        $view = $this->blade('<x-button type="submit">Search</x-button>');

        $view->assertSee('type="submit"', false)
            ->assertDontSee('type="button"', false);
    }

    public function test_it_renders_a_link_when_given_an_href(): void
    {
        $view = $this->blade('<x-button variant="secondary" href="https://example.com">Company Site</x-button>');

        $view->assertSee('<a href="https://example.com"', false)
            ->assertDontSee('<button', false)
            ->assertSee('bg-violet/10', false)
            ->assertSee('dark:bg-white/10', false);
    }

    public function test_it_merges_extra_classes_and_attributes(): void
    {
        $view = $this->blade('<x-button class="w-full" disabled>Search</x-button>');

        $view->assertSee('w-full', false)
            ->assertSee('disabled', false);
    }

    public function test_it_rejects_an_unknown_variant(): void
    {
        $this->expectException(ViewException::class);
        $this->expectExceptionMessage('Unknown button variant [tertiary]');

        $this->blade('<x-button variant="tertiary">Oops</x-button>');
    }
}
