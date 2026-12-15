{{--
    Light / dark toggle (design: "Light - Dark Toggle Button").

    Usage (on the header, where its white icons sit on a dark background):
        <x-theme-toggle />

    A switch between light and dark mode: sun icon, a 48×24 white track with a violet knob,
    moon icon. The knob sits left in light mode and right in dark mode, and turns light
    violet on hover. Clicking it saves "light" or "dark" the same way Settings → Appearance
    does (choose "System" there to follow the operating system again).

    The knob position comes from the `.dark` class on <html>, so it is right on first paint;
    the small script below only handles clicks and keeps aria-checked in sync.
--}}
<button
    type="button"
    role="switch"
    aria-checked="false"
    aria-label="Dark mode"
    data-theme-toggle
    {{ $attributes->class('group inline-flex shrink-0 cursor-pointer items-center gap-4 rounded-full text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white') }}
>
    {{-- Sun --}}
    <svg class="size-5 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
        <circle cx="10" cy="10" r="4.25" fill="currentColor" />
        <path d="M10 1.25v2.5m0 12.5v2.5M1.25 10h2.5m12.5 0h2.5M3.8 3.8l1.77 1.77m8.86 8.86 1.77 1.77M3.8 16.2l1.77-1.77m8.86-8.86 1.77-1.77" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
    </svg>

    {{-- Track and knob: knob is 6px from the left, or 22px further right in dark mode --}}
    <span class="flex h-6 w-12 shrink-0 items-center rounded-full bg-white p-1.5">
        <span class="size-3.5 rounded-full bg-violet transition-[translate,background-color] duration-200 group-hover:bg-light-violet motion-reduce:transition-none dark:translate-x-5.5"></span>
    </span>

    {{-- Moon --}}
    <svg class="size-3 shrink-0" viewBox="0 0 12 12" aria-hidden="true">
        <path fill="currentColor" d="M11.5 7.47A5.5 5.5 0 1 1 4.53.5a4.28 4.28 0 0 0 6.97 6.97Z" />
    </svg>
</button>

@once
    <script>
        (() => {
            // Run once per page load, even if Livewire navigation re-runs this script,
            // so a click is never handled twice.
            if (window.devjobsThemeToggle) return;
            window.devjobsThemeToggle = true;

            const isDark = () => document.documentElement.classList.contains('dark');

            // Pages with Flux's JS (Livewire layouts) expose an `appearance` setter on window.Flux;
            // plain pages only have the applyAppearance() helper from Flux's inline head script.
            const setAppearance = (value) => {
                if (typeof window.Flux?.applyAppearance === 'function') {
                    window.Flux.applyAppearance(value);
                } else if (window.Flux) {
                    window.Flux.appearance = value;
                }
            };

            const sync = () => document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
                toggle.setAttribute('aria-checked', String(isDark()));
            });

            document.addEventListener('click', (event) => {
                if (event.target.closest('[data-theme-toggle]')) {
                    setAppearance(isDark() ? 'light' : 'dark');
                }
            });

            // Follow every appearance change, wherever it comes from (this toggle, Settings, the OS).
            new MutationObserver(sync).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
            document.addEventListener('DOMContentLoaded', sync);
            document.addEventListener('livewire:navigated', sync);
            sync();
        })();
    </script>
@endonce
