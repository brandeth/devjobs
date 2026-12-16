{{--
    The dashboard's menu, for the site header's `menu` slot (not in the designs).

    Usage:
        <x-site-header>
            <x-slot:menu><x-dashboard-menu /></x-slot:menu>
            …
        </x-site-header>

    From 768px: "Your jobs" and "Company" links (white; the current page underlined),
    then the theme toggle and a 32px avatar with the user's initials. The avatar opens
    an account menu: name and email, View job board, Settings and Log out. On mobile
    the page links move into that menu, so the row only holds the toggle and avatar.
    Everything is 32px tall or less, so the header row keeps its designed height.
--}}
@php
    $user = auth()->user();
    $pages = [
        ['label' => __('Your jobs'), 'url' => route('dashboard'), 'current' => request()->routeIs('dashboard', 'dashboard.jobs.*')],
        ['label' => __('Company'), 'url' => route('dashboard.company'), 'current' => request()->routeIs('dashboard.company')],
    ];
    $itemBase = 'flex w-full cursor-pointer items-center rounded-sm px-3 py-2.5 text-left text-preset-4 transition-colors hover:bg-violet/10 focus-visible:bg-violet/10 focus-visible:outline-none dark:hover:bg-white/10 dark:focus-visible:bg-white/10';
    $itemColors = fn (bool $current) => $current
        ? 'font-bold text-violet dark:text-light-violet'
        : 'text-very-dark-blue hover:text-violet focus-visible:text-violet dark:text-white dark:hover:text-white';
    $item = $itemBase.' '.$itemColors(false);
@endphp

<nav aria-label="{{ __('Dashboard') }}" class="flex items-center gap-6 text-preset-4-bold max-md:hidden">
    @foreach ($pages as $page)
        <a
            href="{{ $page['url'] }}"
            wire:navigate
            @if ($page['current']) aria-current="page" @endif
            @class([
                'relative rounded-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white',
                'text-white after:absolute after:inset-x-0 after:-bottom-1.5 after:h-0.5 after:rounded-full after:bg-white' => $page['current'],
                'text-white/75 hover:text-white' => ! $page['current'],
            ])
        >{{ $page['label'] }}</a>
    @endforeach
</nav>

<x-theme-toggle />

<div
    class="relative"
    x-data="{ open: false }"
    x-on:keydown.escape.window="if (open) { open = false; $refs.button.focus() }"
    x-on:click.outside="open = false"
>
    <button
        type="button"
        x-ref="button"
        x-on:click="open = ! open"
        x-bind:aria-expanded="open"
        aria-expanded="false"
        aria-controls="account-menu"
        class="flex size-8 cursor-pointer items-center justify-center rounded-full bg-white text-preset-5 text-violet transition-colors hover:bg-light-grey focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white"
        data-test="account-menu-button"
    >
        <span class="sr-only">{{ __('Account menu for :name', ['name' => $user->name]) }}</span>
        <span aria-hidden="true">{{ $user->initials() }}</span>
    </button>

    <div
        id="account-menu"
        x-show="open"
        x-cloak
        x-transition.origin.top.right
        class="absolute top-full right-0 z-50 mt-3 w-64 rounded-md bg-white p-2 shadow-[0_8px_24px_rgba(25,32,45,0.16)] dark:bg-very-dark-blue dark:shadow-[0_8px_24px_rgba(0,0,0,0.5)]"
    >
        <div class="border-b border-very-dark-blue/10 px-3 pt-2 pb-3 dark:border-white/10">
            <p class="truncate text-preset-4-bold text-very-dark-blue dark:text-white">{{ $user->name }}</p>
            <p class="truncate text-preset-5 font-normal text-dark-grey">{{ $user->email }}</p>
        </div>

        <ul class="flex flex-col pt-2">
            @foreach ($pages as $page)
                <li class="md:hidden">
                    <a href="{{ $page['url'] }}" wire:navigate @if ($page['current']) aria-current="page" @endif class="{{ $itemBase }} {{ $itemColors($page['current']) }}">{{ $page['label'] }}</a>
                </li>
            @endforeach
            <li><a href="{{ route('home') }}" class="{{ $item }}">{{ __('View job board') }}</a></li>
            @unless (auth()->user()?->isDemo())
                <li><a href="{{ route('profile.edit') }}" wire:navigate class="{{ $itemBase }} {{ $itemColors(request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')) }}">{{ __('Settings') }}</a></li>
            @endunless
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $item }}" data-test="logout-button">{{ __('Log out') }}</button>
                </form>
            </li>
        </ul>
    </div>
</div>
