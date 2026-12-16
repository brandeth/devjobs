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

    Account links (not in the designs) sit before the theme toggle. Guests get "Log in"
    and a "Try the demo" button (or "Sign up" when demo mode is off), signed-in users a
    "Dashboard" link. On mobile there's no room for text, so a single account icon links
    to the login page (which also offers the demo) or the dashboard.
    They're all 32px tall or less, so the logo row keeps the designed height.
    Pass :account-links="false" to leave them out (the sign-in and sign-up pages do).
    A `menu` slot replaces them and the theme toggle, for the dashboard's navigation
    (see <x-dashboard-menu>, which places the toggle itself).
--}}
@props([
    'accountLinks' => true,
    'menu' => null,
])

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
            <div class="flex items-center gap-6 md:gap-8">
                @if ($menu)
                {{ $menu }}
                @elseif ($accountLinks)
                @php
                    $link = 'rounded-sm text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white';
                    $button = 'inline-flex h-8 items-center rounded-md bg-white px-4 text-violet transition-colors hover:bg-light-grey focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white';
                    [$accountUrl, $accountLabel] = auth()->check() ? [route('dashboard'), 'Dashboard'] : [route('login'), 'Log in'];
                @endphp

                {{-- Mobile: one icon (24px, with a 48px hit area) --}}
                <a href="{{ $accountUrl }}" class="{{ $link }} relative after:absolute after:-inset-3 hover:text-white/75 md:hidden" data-test="account-icon-link">
                    <span class="sr-only">{{ $accountLabel }}</span>
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="10.5" stroke="currentColor" stroke-width="2" />
                        <circle cx="12" cy="9.5" r="3.5" stroke="currentColor" stroke-width="2" />
                        <path d="M5.5 19c1.4-2.4 3.8-3.75 6.5-3.75s5.1 1.35 6.5 3.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </a>

                <nav aria-label="Account" class="flex items-center gap-6 text-preset-4-bold max-md:hidden">
                    @auth
                        <a href="{{ route('dashboard') }}" class="{{ $link }} transition-colors hover:text-white/75">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="{{ $link }} transition-colors hover:text-white/75">Log in</a>
                        @if (config('demo.enabled'))
                            <form method="POST" action="{{ route('demo.store') }}">
                                @csrf
                                <button type="submit" class="{{ $button }} cursor-pointer" data-test="header-demo-button">Try the demo</button>
                            </form>
                        @elseif (Route::has('register'))
                            <a href="{{ route('register') }}" class="{{ $button }}">Sign up</a>
                        @endif
                    @endauth
                </nav>
                @endif

                @unless ($menu)
                    <x-theme-toggle />
                @endunless
            </div>
        </div>

        {{ $slot }}
    </div>
</header>
