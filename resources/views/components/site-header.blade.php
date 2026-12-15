{{--
    Site header (design: "Header" on "Home - Desktop - Light").

    Usage:
        <x-site-header>
            <x-search-filters :action="route('home')" />
        </x-site-header>

    A 160px violet band with a 100px rounded bottom-left corner (md and up) and three
    faint rounded shapes, with the devjobs logo and the theme toggle on top. Anything in
    the slot sits 44px below the logo row; the search filters are 80px tall, so they
    hang 40px below the band, as designed. The band is the same in light and dark mode.
--}}
<header {{ $attributes->class('relative px-6 md:px-10') }}>
    {{--
        Background: the shapes are 515×457, white at 8%, rotated around their top-left
        corner. They sit at fixed pixel offsets from the left edge, as in both the desktop
        and tablet designs, so on narrower screens the right-hand shape is out of view.
    --}}
    <div class="absolute inset-x-0 top-0 h-40 overflow-hidden bg-violet md:rounded-bl-[100px]" aria-hidden="true">
        <div class="absolute -top-78.5 left-216.25 h-114.25 w-128.75 origin-top-left rotate-12 rounded-5xl bg-white/8"></div>
        <div class="absolute -top-136 left-9.25 h-114.25 w-128.75 origin-top-left -rotate-35 rounded-5xl bg-white/8"></div>
        <div class="absolute -top-37 -left-72.5 h-114.25 w-128.75 origin-top-left -rotate-35 rounded-5xl bg-white/8"></div>
    </div>

    <div class="relative mx-auto flex max-w-277.5 flex-col gap-11 pt-11">
        <div class="flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="rounded-sm text-[2rem] leading-none font-bold text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                devjobs
            </a>
            <x-theme-toggle />
        </div>

        {{ $slot }}
    </div>
</header>
