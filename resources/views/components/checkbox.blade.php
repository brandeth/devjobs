{{--
    Checkbox with a label, styled like the search bar's "Full Time Only" box:
    24×24, violet when checked. Dark mode follows the app appearance.

    Usage:
        <x-checkbox name="remember" label="Remember me" :checked="old('remember')" />

    Other attributes go on the <input>.
--}}
@props([
    'name',
    'label',
    'checked' => false,
    'value' => '1',
])

<label class="group/checkbox flex w-fit cursor-pointer items-center gap-4 text-preset-4 text-very-dark-blue dark:text-white">
    <span class="relative flex size-6 shrink-0">
        <input
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($checked)
            {{ $attributes->class('peer size-6 cursor-pointer appearance-none rounded-sm bg-very-dark-blue/10 transition-colors checked:bg-violet not-checked:group-hover/checkbox:bg-violet/25 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:bg-white/10') }}
        >
        <svg class="pointer-events-none absolute inset-0 hidden size-6 text-white peer-checked:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="m7 12.5 3.5 3.5L17 8.5" stroke="currentColor" stroke-width="2" />
        </svg>
    </span>
    <span>{{ $label }}</span>
</label>
