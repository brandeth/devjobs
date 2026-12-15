{{--
    Job listing card (designs: "Job Listing Card - Light" and "Job Listing Card - Dark").
    Dark mode follows the app appearance (the `.dark` class Flux puts on <html>).

    Usage:
        <x-job-listing-card
            title="Senior Software Engineer"
            company="Scoot"
            location="United Kingdom"
            contract="Full Time"
            :posted-at="now()->subHours(5)"
            logo="/images/logos/scoot.svg"
            logo-background="#E99210"
            :href="route('jobs.show', $job)"
        />

    posted-at accepts a date (shown as "5h ago") or a ready-made string.
    Without a logo, the company's first letter is shown on the logo background.
--}}
@props([
    'title',
    'company',
    'location',
    'contract',
    'postedAt',
    'logo' => null,
    'logoBackground' => null,
    'href' => null,
])

@php
    $postedDate = $postedAt instanceof \DateTimeInterface ? \Illuminate\Support\Carbon::instance($postedAt) : null;
    $postedLabel = $postedDate?->diffForHumans(short: true) ?? $postedAt;

    // On a light brand color (such as #F2DECB) the fallback letter is dark instead of white.
    $lightLogoBackground = false;
    if (is_string($logoBackground) && preg_match('/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i', $logoBackground, $rgb)) {
        $lightLogoBackground = (0.299 * hexdec($rgb[1]) + 0.587 * hexdec($rgb[2]) + 0.114 * hexdec($rgb[3])) > 186;
    }
@endphp

<article {{ $attributes->class([
    'group relative mt-6.25 flex flex-col gap-6 rounded-md bg-white px-8 pb-5.25 dark:bg-very-dark-blue',
    'has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-2 has-[a:focus-visible]:outline-violet',
]) }}>
    {{-- Logo: 50×50, half of it sits above the card --}}
    <div
        @class([
            '-mt-6.25 flex size-12.5 shrink-0 items-center justify-center overflow-hidden rounded-2xl',
            'bg-violet' => ! $logoBackground,
        ])
        @if ($logoBackground) style="background-color: {{ $logoBackground }}" @endif
    >
        @if ($logo)
            <img src="{{ $logo }}" alt="" class="max-h-[80%] max-w-[80%]" loading="lazy">
        @else
            <span @class(['text-preset-3', 'text-very-dark-blue' => $lightLogoBackground, 'text-white' => ! $lightLogoBackground]) aria-hidden="true">{{ mb_strtoupper(mb_substr($company, 0, 1)) }}</span>
        @endif
    </div>

    <div class="flex flex-col gap-10">
        {{--
            Reserves room for a 2-line title so every card has the same height:
            time 26px + 12px + title 2 × 25px + 12px + company 26px = 126px (min-h-31.5).
            With a 1-line title the spare 25px sits below the company, before the location.
        --}}
        <div class="flex min-h-31.5 flex-col gap-3">
            <p class="flex items-center gap-3 text-preset-4 text-dark-grey">
                @if ($postedDate)
                    <time datetime="{{ $postedDate->toIso8601String() }}">{{ $postedLabel }}</time>
                @else
                    <span>{{ $postedLabel }}</span>
                @endif
                <span class="size-1 rounded-full bg-dark-grey" aria-hidden="true"></span>
                <span>{{ $contract }}</span>
            </p>

            {{-- At most 2 lines; longer titles are cut off with "…" (full title in the tooltip) --}}
            <h3 title="{{ $title }}" @class([
                'line-clamp-2 text-preset-3 text-very-dark-blue dark:text-white',
                'transition-colors group-hover:text-dark-grey' => $href,
            ])>
                @if ($href)
                    {{-- The ::after overlay makes the whole card clickable --}}
                    <a href="{{ $href }}" class="outline-none after:absolute after:inset-0 after:content-['']">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h3>

            <p class="text-preset-4 text-dark-grey">{{ $company }}</p>
        </div>

        <p class="text-preset-5 text-violet">{{ $location }}</p>
    </div>
</article>
