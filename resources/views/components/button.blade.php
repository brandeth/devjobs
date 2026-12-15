{{--
    Button (design: "Buttons").

    Usage:
        <x-button>Load More</x-button>
        <x-button type="submit">Search</x-button>
        <x-button variant="secondary" href="https://scoot.com">Company Site</x-button>

    Variants:
        primary   "Button Style 1": violet, white text; light-violet on hover.
        secondary "Button Style 2": violet at 10%, violet text; violet at 35% on hover.
                  In dark mode it is "Button Style 3": white at 10%, white text; white at 25% on hover.

    With href it renders a link (<a>), otherwise a <button> (type="button" unless you pass one).
    Extra attributes and classes are merged onto the element.
--}}
@props([
    'variant' => 'primary',
    'href' => null,
])

@php
    $classes = [
        'inline-flex shrink-0 cursor-pointer items-center justify-center rounded-md text-center text-preset-4-bold transition-colors',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet',
        match ($variant) {
            'primary' => 'bg-violet px-8 py-3 text-white hover:bg-light-violet',
            'secondary' => 'bg-violet/10 px-5 py-3.5 text-violet hover:bg-violet/35 dark:bg-white/10 dark:text-white dark:hover:bg-white/25',
            default => throw new InvalidArgumentException("Unknown button variant [{$variant}]. Use primary or secondary."),
        },
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
