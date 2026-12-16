{{--
    Settings pages: links to each settings page on the left (above, on mobile), and the
    page's heading and form on the right. The forms themselves use Flux components,
    whose accent color is the devjobs violet.
--}}
@php
    $pages = [
        ['label' => __('Profile'), 'route' => 'profile.edit'],
        ['label' => __('Security'), 'route' => 'security.edit'],
        ['label' => __('Appearance'), 'route' => 'appearance.edit'],
    ];
@endphp

<div class="flex items-start gap-10 max-md:flex-col max-md:gap-8">
    <nav aria-label="{{ __('Settings') }}" class="w-full shrink-0 md:w-55">
        <ul class="flex gap-2 overflow-x-auto md:flex-col">
            @foreach ($pages as $page)
                @php($current = request()->routeIs($page['route']))
                <li>
                    <a
                        href="{{ route($page['route']) }}"
                        wire:navigate
                        @if ($current) aria-current="page" @endif
                        @class([
                            'block rounded-md px-4 py-2.5 text-preset-4 whitespace-nowrap transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet',
                            'bg-violet/10 font-bold text-violet dark:bg-white/10 dark:text-white' => $current,
                            'text-dark-grey hover:bg-violet/5 hover:text-violet dark:hover:bg-white/5 dark:hover:text-white' => ! $current,
                        ])
                    >{{ $page['label'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="w-full min-w-0 flex-1 md:border-l md:border-very-dark-blue/10 md:pl-10 md:dark:border-white/10">
        <h2 class="text-preset-3 text-very-dark-blue dark:text-white">{{ $heading ?? '' }}</h2>
        @if (filled($subheading ?? null))
            <p class="mt-2 text-preset-4 text-dark-grey">{{ $subheading }}</p>
        @endif

        <div class="mt-6 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
