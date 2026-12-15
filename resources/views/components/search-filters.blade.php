{{--
    Search filters bar (designs: "Search Filters - Light" and "Search Filters - Dark").
    Dark mode follows the app appearance (the `.dark` class Flux puts on <html>).

    Usage:
        <x-search-filters :action="route('home')" />

    A plain GET form that submits `title`, `location` and `full_time` (1 when checked).
    By default the fields are filled from the current request's query string, so the
    values survive a search; pass title / location / full-time to set them yourself.

    From tablet (md, 768px) up it is one 80px row, as designed. On tablet (768–1023px) the
    parts are tighter, the title placeholder is "Filter by title…", the checkbox reads
    "Full Time" and the button has 14px side padding. Below 768px the fields stack, and
    below 640px (sm) the button also moves under the checkbox at full width.
--}}
@props([
    'action' => null,
    'title' => request()->query('title'),
    'location' => request()->query('location'),
    'fullTime' => request()->boolean('full_time'),
])

<form
    method="GET"
    action="{{ $action ?? url()->current() }}"
    role="search"
    {{ $attributes->class('flex flex-col rounded-md bg-white dark:bg-very-dark-blue md:h-20 md:flex-row md:items-center md:pr-4') }}
>
    {{-- Title --}}
    <label class="flex h-20 items-center gap-4 px-8 md:min-w-0 md:flex-1 md:px-6 lg:pl-8">
        <svg class="size-6 shrink-0 text-violet" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="3" />
            <path d="m15.5 15.5 6.5 6.5" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
        </svg>
        <span class="sr-only">Filter by title, companies or expertise</span>
        <input
            type="text"
            name="title"
            value="{{ $title }}"
            placeholder="Filter by title, companies, expertise…"
            data-tablet-placeholder="Filter by title…"
            enterkeyhint="search"
            class="min-w-0 flex-1 truncate bg-transparent text-preset-4 text-very-dark-blue caret-violet outline-none placeholder:text-very-dark-blue/50 dark:text-white dark:placeholder:text-white/50"
        >
    </label>

    {{-- Location --}}
    <label class="flex h-20 items-center gap-4 border-t border-dark-grey/20 px-8 md:w-54 md:shrink-0 md:border-t-0 md:border-l md:px-6 lg:w-75 lg:px-8">
        <svg class="h-6 w-4.25 shrink-0 text-violet" viewBox="0 0 17 24" aria-hidden="true">
            <path fill="currentColor" fill-rule="evenodd" d="M8.5 0A8.5 8.5 0 0 0 0 8.5C0 14.9 8.5 24 8.5 24S17 14.9 17 8.5A8.5 8.5 0 0 0 8.5 0Zm0 12a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Z" />
        </svg>
        <span class="sr-only">Filter by location</span>
        <input
            type="text"
            name="location"
            value="{{ $location }}"
            placeholder="Filter by location…"
            enterkeyhint="search"
            class="min-w-0 flex-1 truncate bg-transparent text-preset-4 text-very-dark-blue caret-violet outline-none placeholder:text-very-dark-blue/50 dark:text-white dark:placeholder:text-white/50"
        >
    </label>

    {{--
        Full time + submit (below 640px the button gets its own full-width row).
        Tablet spacing from the design: 24px after the divider, 27px before the button.
    --}}
    <div class="flex flex-col items-start gap-6 border-t border-dark-grey/20 px-8 py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:py-4 md:h-full md:shrink-0 md:gap-6.75 md:border-t-0 md:border-l md:py-0 md:pr-0 md:pl-6 lg:gap-8 lg:pl-8">
        <label class="group/checkbox flex cursor-pointer items-center gap-4 text-preset-4-bold whitespace-nowrap text-very-dark-blue dark:text-white">
            <span class="relative flex size-6 shrink-0">
                <input
                    type="checkbox"
                    name="full_time"
                    value="1"
                    @checked($fullTime)
                    class="peer size-6 cursor-pointer appearance-none rounded-sm bg-very-dark-blue/10 transition-colors dark:bg-white/10 checked:bg-violet not-checked:group-hover/checkbox:bg-violet/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet"
                >
                <svg class="pointer-events-none absolute inset-0 hidden size-6 text-white peer-checked:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m7 12.5 3.5 3.5L17 8.5" stroke="currentColor" stroke-width="2" />
                </svg>
            </span>
            <span>Full Time<span class="md:max-lg:hidden"> Only</span></span>
        </label>

        <x-button type="submit" class="w-full sm:w-auto md:max-lg:px-3.5">Search</x-button>
    </div>
</form>

@once
    <script>
        (() => {
            // On tablet (768–1023px) the title field is narrow, so it shows the design's
            // shorter placeholder. Runs once per page, even with Livewire navigation.
            if (window.devjobsSearchPlaceholders) return;
            window.devjobsSearchPlaceholders = true;

            const tablet = window.matchMedia('(min-width: 768px) and (max-width: 1023.98px)');

            const update = () => document.querySelectorAll('[data-tablet-placeholder]').forEach((input) => {
                input.dataset.fullPlaceholder ??= input.placeholder;
                input.placeholder = tablet.matches ? input.dataset.tabletPlaceholder : input.dataset.fullPlaceholder;
            });

            tablet.addEventListener('change', update);
            document.addEventListener('DOMContentLoaded', update);
            document.addEventListener('livewire:navigated', update);
            update();
        })();
    </script>
@endonce
