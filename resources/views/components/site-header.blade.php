{{--
    Site header (design: "Header" on "Home - Desktop - Light").

    Usage:
        <x-site-header>
            <x-search-filters :action="route('home')" />
        </x-site-header>

    A violet band with faint rounded shapes, with the devjobs logo and the theme toggle
    on top, and the slot (the search filters) below them, hanging 40px below the band.
    Mobile: 136px band, square corners, 32px above the logo row and 32px below it.
    md and up: 160px band with a 100px rounded bottom-left corner, 44px above and below.
    The band is the same in light and dark mode.
--}}
<header {{ $attributes->class('relative px-6 md:px-10') }}>
    {{--
        Background: the shapes are 515×457, white at 8%, rotated around their top-left
        corner. They sit at fixed pixel offsets from the left edge, as in both the desktop
        and tablet designs, so on narrower screens the right-hand shape is out of view.
    --}}
    {{-- On mobile the two left shapes sit 75px higher, as in the mobile design. --}}
    <div class="absolute inset-x-0 top-0 h-34 overflow-hidden bg-violet md:h-40 md:rounded-bl-[100px]" aria-hidden="true">
        <div class="absolute -top-78.5 left-216.25 h-114.25 w-128.75 origin-top-left rotate-12 rounded-5xl bg-white/8"></div>
        <div class="absolute -top-154.5 left-9.25 md:-top-136 h-114.25 w-128.75 origin-top-left -rotate-35 rounded-5xl bg-white/8"></div>
        <div class="absolute -top-56 -left-72.5 md:-top-37 h-114.25 w-128.75 origin-top-left -rotate-35 rounded-5xl bg-white/8"></div>
    </div>

    <div class="relative mx-auto flex max-w-277.5 flex-col gap-8 pt-8 md:gap-11 md:pt-11">
        <div class="flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="rounded-sm text-[2rem] leading-none font-bold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                devjobs
            </a>
            <x-theme-toggle />
        </div>

        {{ $slot }}
    </div>
</header>
