{{--
    Company logo: the company's logo centered on its brand color.

    Usage:
        <x-company-logo company="Scoot" logo="/images/logos/scoot.svg" background="#E99210" class="size-12.5 rounded-2xl" />

    Size, shape and the fallback letter's size come from the caller (class / letter-class).
    Without a logo, the company's first letter is shown: white, or very-dark-blue on a
    light brand color such as #F2DECB. Without a background, it's violet.
--}}
@props([
    'company',
    'logo' => null,
    'background' => null,
    'letterClass' => 'text-preset-3',
])

@php
    $lightBackground = false;
    if (is_string($background) && preg_match('/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i', $background, $rgb)) {
        $lightBackground = (0.299 * hexdec($rgb[1]) + 0.587 * hexdec($rgb[2]) + 0.114 * hexdec($rgb[3])) > 186;
    }
@endphp

<div
    {{ $attributes->class(['flex shrink-0 items-center justify-center overflow-hidden', 'bg-violet' => ! $background]) }}
    @if ($background) style="background-color: {{ $background }}" @endif
>
    @if ($logo)
        <img src="{{ $logo }}" alt="" class="max-h-[80%] max-w-[80%]" loading="lazy">
    @else
        <span @class([$letterClass, 'text-very-dark-blue' => $lightBackground, 'text-white' => ! $lightBackground]) aria-hidden="true">{{ mb_strtoupper(mb_substr($company, 0, 1)) }}</span>
    @endif
</div>
