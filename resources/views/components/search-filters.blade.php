{{--
    Search filters bar (designs: "Search Filters - Light" and "Search Filters - Dark").
    Dark mode follows the app appearance (the `.dark` class Flux puts on <html>).

    Usage:
        <x-search-filters :action="route('home')" />

    A plain GET form that submits `title`, `location` and `full_time` (1 when checked).
    By default the fields are filled from the current request's query string, so the
    values survive a search; pass title / location / full-time to set them yourself.

    Desktop (lg, 1024px and up) is one 80px row, as designed. Below that the fields stack,
    and below 640px (sm) the button also moves under the checkbox at full width.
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
    {{ $attributes->class('flex flex-col rounded-md bg-white dark:bg-very-dark-blue lg:h-20 lg:flex-row lg:items-center lg:pr-4') }}
>
    {{-- Title --}}
    <label class="flex h-20 items-center gap-4 px-8 lg:min-w-0 lg:flex-1 lg:pr-6">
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
            enterkeyhint="search"
            class="min-w-0 flex-1 truncate bg-transparent text-preset-4 text-very-dark-blue caret-violet outline-none placeholder:text-very-dark-blue/50 dark:text-white dark:placeholder:text-white/50"
        >
    </label>

    {{-- Location --}}
    <label class="flex h-20 items-center gap-4 border-t border-dark-grey/20 px-8 lg:w-75 lg:shrink-0 lg:border-t-0 lg:border-l">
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

    {{-- Full time + submit (below 640px the button gets its own full-width row) --}}
    <div class="flex flex-col items-start gap-6 border-t border-dark-grey/20 px-8 py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:py-4 lg:h-full lg:shrink-0 lg:border-t-0 lg:border-l lg:py-0 lg:pr-0">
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
            Full Time Only
        </label>

        <button
            type="submit"
            class="w-full shrink-0 cursor-pointer rounded-md bg-violet px-8 py-3 sm:w-auto text-preset-4-bold text-white transition-colors hover:bg-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet"
        >Search</button>
    </div>
</form>
