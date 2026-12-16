{{--
    Search filters bar (designs: "Search Filters - Light" and "Search Filters - Dark",
    plus the search bars on "Home - Tablet - Light" and "Home - Mobile - Light").
    Dark mode follows the app appearance (the `.dark` class Flux puts on <html>).

    Usage:
        <x-search-filters :action="route('home')" />

    A plain GET form that submits `title`, `location` and `full_time` (1 when checked).

    Inside a Livewire component, pass `live` to search without reloading the page:
        <x-search-filters live />
    The fields then bind to the component's $draft['title'], ['location'] and
    ['fullTime'], and submitting calls its search() method, which applies them. The form is wire:ignore'd, so re-renders leave
    what the user typed, the placeholders and the mobile dialog alone.
    By default the fields are filled from the current request's query string, so the
    values survive a search; pass title / location / full-time to set them yourself.

    Every size is one 80px white bar:
    - Desktop (lg, 1024px and up): title, location, "Full Time Only" and Search, as designed.
    - Tablet (md, 768–1023px): the same parts, tighter; the title placeholder is
      "Filter by title…", the checkbox reads "Full Time" and the button is narrower.
    - Mobile (below 768px): only the title field (no icon), a filter icon button and a
      48×48 search icon button. The filter button opens a dialog holding the location
      field, the checkbox and a full-width Search button. The design doesn't show that
      dialog, so its look is an assumption. From md up the same <dialog> is laid out
      inline (display: contents), so each field exists only once in the form.
--}}
@props([
    'action' => null,
    'title' => request()->query('title'),
    'location' => request()->query('location'),
    'fullTime' => request()->boolean('full_time'),
    'live' => false,
])

<form
    method="GET"
    action="{{ $action ?? url()->current() }}"
    role="search"
    @if ($live) wire:submit="search" wire:ignore @endif
    {{ $attributes->class('flex h-20 items-center gap-6 rounded-md bg-white px-4 dark:bg-very-dark-blue md:gap-0 md:pr-4 md:pl-0') }}
>
    {{-- Title (mobile: placeholder only, starting 16px in, as designed) --}}
    <label class="flex h-full min-w-0 flex-1 items-center gap-4 md:px-6 lg:pl-8">
        <svg class="size-6 shrink-0 text-violet max-md:hidden" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="3" />
            <path d="m15.5 15.5 6.5 6.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        </svg>
        <span class="sr-only">Filter by title, companies or expertise</span>
        <input
            type="text"
            name="title"
            value="{{ $title }}"
            @if ($live) wire:model="draft.title" @endif
            placeholder="Filter by title, companies, expertise…"
            data-short-placeholder="Filter by title…"
            enterkeyhint="search"
            class="min-w-0 flex-1 truncate bg-transparent text-preset-4 text-very-dark-blue caret-violet outline-none placeholder:text-very-dark-blue/50 dark:text-white dark:placeholder:text-white/50"
        >
    </label>

    {{-- Mobile only: open the other filters, and search (20px icon, 24px gap, 48×48 button) --}}
    <button
        type="button"
        aria-label="More filters"
        aria-haspopup="dialog"
        data-search-filters-open
        class="relative flex size-5 shrink-0 cursor-pointer items-center justify-center rounded-sm text-dark-grey transition-colors after:absolute after:-inset-3 hover:text-violet focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-violet dark:text-white dark:hover:text-light-violet md:hidden"
    >
        <svg class="size-5" viewBox="0 0 20 20" aria-hidden="true">
            <path fill="currentColor" d="M19.11 0H.89a.89.89 0 0 0-.63 1.52l7.3 7.3v8.13c0 .3.15.58.4.74l3.15 2.16a.89.89 0 0 0 1.39-.74V8.82l7.3-7.3A.89.89 0 0 0 19.11 0Z" />
        </svg>
    </button>

    <button
        type="submit"
        aria-label="Search"
        class="flex size-12 shrink-0 cursor-pointer items-center justify-center rounded-md bg-violet text-white transition-colors hover:bg-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet md:hidden"
    >
        <svg class="size-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="3" />
            <path d="m15.5 15.5 6.5 6.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        </svg>
    </button>

    {{--
        Mobile: a modal dialog, 327px wide at most, opened by the filter button; Escape or a
        click outside closes it. md and up: display: contents, so its children sit in the bar.
    --}}
    <dialog
        aria-label="More filters"
        data-search-filters-dialog
        closedby="any"
        class="m-auto w-[calc(100%-3rem)] max-w-81.75 rounded-md bg-white p-0 text-very-dark-blue backdrop:bg-black/50 dark:bg-very-dark-blue dark:text-white md:contents"
    >
        {{-- Location --}}
        <label class="flex h-20 items-center gap-4 px-6 md:w-54 md:shrink-0 md:border-l md:border-dark-grey/20 lg:w-75 lg:px-8">
            <svg class="h-6 w-4.25 shrink-0 text-violet" viewBox="0 0 17 24" aria-hidden="true">
                <path fill="currentColor" fill-rule="evenodd" d="M8.5 0A8.5 8.5 0 0 0 0 8.5C0 14.9 8.5 24 8.5 24S17 14.9 17 8.5A8.5 8.5 0 0 0 8.5 0Zm0 12a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z" />
            </svg>
            <span class="sr-only">Filter by location</span>
            <input
                type="text"
                name="location"
                value="{{ $location }}"
                @if ($live) wire:model="draft.location" @endif
                placeholder="Filter by location…"
                enterkeyhint="search"
                class="min-w-0 flex-1 truncate bg-transparent text-preset-4 text-very-dark-blue caret-violet outline-none placeholder:text-very-dark-blue/50 dark:text-white dark:placeholder:text-white/50"
            >
        </label>

        {{--
            Full time + submit. Mobile dialog: stacked, full-width button.
            Tablet spacing from the design: 24px after the divider, 27px before the button.
        --}}
        <div class="flex flex-col gap-6 border-t border-dark-grey/20 p-6 md:h-full md:shrink-0 md:flex-row md:items-center md:gap-6.75 md:border-t-0 md:border-l md:py-0 md:pr-0 md:pl-6 lg:gap-8 lg:pl-8">
            <label class="group/checkbox flex cursor-pointer items-center gap-4 text-preset-4-bold whitespace-nowrap text-very-dark-blue dark:text-white">
                <span class="relative flex size-6 shrink-0">
                    <input
                        type="checkbox"
                        name="full_time"
                        value="1"
                        @checked($fullTime)
                        @if ($live) wire:model="draft.fullTime" @endif
                        class="peer size-6 cursor-pointer appearance-none rounded-sm bg-very-dark-blue/10 transition-colors dark:bg-white/10 checked:bg-violet not-checked:group-hover/checkbox:bg-violet/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet"
                    >
                    <svg class="pointer-events-none absolute inset-0 hidden size-6 text-white peer-checked:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m7 12.5 3.5 3.5L17 8.5" stroke="currentColor" stroke-width="2" />
                    </svg>
                </span>
                <span>Full Time<span class="md:max-lg:hidden"> Only</span></span>
            </label>

            <x-button type="submit" class="w-full md:w-auto md:max-lg:px-3.5">Search</x-button>
        </div>
    </dialog>
</form>

@once
    <script>
        (() => {
            // Runs once per page, even if Livewire navigation re-runs this script.
            if (window.devjobsSearchFilters) return;
            window.devjobsSearchFilters = true;

            // Below 1024px the title field is narrow, so it shows the design's shorter placeholder.
            const narrow = window.matchMedia('(max-width: 1023.98px)');
            const mobile = window.matchMedia('(max-width: 767.98px)');

            const updatePlaceholders = () => document.querySelectorAll('[data-short-placeholder]').forEach((input) => {
                input.dataset.fullPlaceholder ??= input.placeholder;
                input.placeholder = narrow.matches ? input.dataset.shortPlaceholder : input.dataset.fullPlaceholder;
            });

            // Mobile filter dialog. From 768px up the dialog is laid out inline, so close it
            // if the screen grows while it is open.
            const closeDialogs = () => document.querySelectorAll('[data-search-filters-dialog][open]').forEach((dialog) => dialog.close());

            document.addEventListener('click', (event) => {
                const opener = event.target.closest('[data-search-filters-open]');
                if (opener) {
                    opener.closest('form').querySelector('[data-search-filters-dialog]')?.showModal();
                    return;
                }

                // A click on the backdrop lands on the <dialog> itself (for browsers without closedby).
                if (event.target.matches('[data-search-filters-dialog][open]')) {
                    event.target.close();
                }
            });

            // A search made from the dialog (without a page load, in live mode) closes it.
            document.addEventListener('submit', (event) => {
                event.target.querySelector?.('[data-search-filters-dialog][open]')?.close();
            });

            narrow.addEventListener('change', updatePlaceholders);
            mobile.addEventListener('change', (event) => event.matches || closeDialogs());
            document.addEventListener('DOMContentLoaded', updatePlaceholders);
            document.addEventListener('livewire:navigated', updatePlaceholders);
            updatePlaceholders();
        })();
    </script>
@endonce
