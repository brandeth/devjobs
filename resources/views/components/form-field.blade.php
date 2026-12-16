{{--
    Form field: label, text input and its validation error, in the devjobs style.
    Dark mode follows the app appearance.

    Usage:
        <x-form-field name="email" type="email" label="Email address" required autofocus autocomplete="email" />

        <x-form-field name="password" type="password" label="Password" viewable>
            <x-slot:aside><a href="…">Forgot password?</a></x-slot:aside>
        </x-form-field>

    - The value is old($name) after a failed submit, or `value` (never for passwords).
    - The error is the first one for $name in the default error bag.
    - `viewable` (passwords) adds a Show/Hide button inside the field.
    - `aside` sits at the right of the label row, for a link such as "Forgot password?".
    - `hint` is grey text under the field.
    - Any other attribute (required, autocomplete, placeholder, wire:model…) goes on the
      input, textarea or select.

    type="textarea" gives a multi-line box (pass rows), and type="select" a dropdown
    whose <option>s are the slot:
        <x-form-field name="contract" type="select" label="Contract">
            <option value="full_time">Full Time</option>
        </x-form-field>
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'viewable' => false,
    'aside' => null,
])

@php
    $id = $attributes->get('id', 'field-'.$name);
    $error = $errors->first($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $error ? $id.'-error' : null])->filter()->implode(' ');
    $value = $type === 'password' ? null : old($name, $value);
    $control = [
        'w-full rounded-md border bg-white text-preset-4 text-very-dark-blue caret-violet transition-[border-color,box-shadow] outline-none',
        'placeholder:text-very-dark-blue/50 focus:border-violet focus:ring-3 focus:ring-violet/20',
        'dark:bg-midnight dark:text-white dark:placeholder:text-white/40',
        'border-red-500 dark:border-red-400' => $error,
        'border-very-dark-blue/15 dark:border-white/15' => ! $error,
    ];
@endphp

<div class="flex flex-col gap-2">
    <div class="flex items-baseline justify-between gap-4">
        <label for="{{ $id }}" class="text-preset-5 text-very-dark-blue dark:text-white">{{ $label }}</label>
        @if ($aside)
            <div class="text-preset-5">{{ $aside }}</div>
        @endif
    </div>

    <div class="relative">
        @if ($type === 'textarea')
            <textarea
                id="{{ $id }}"
                name="{{ $name }}"
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                @if ($error) aria-invalid="true" @endif
                {{ $attributes->except('id')->class([...$control, 'block resize-y px-4 py-3']) }}
            >{{ $value }}</textarea>
        @elseif ($type === 'select')
            <select
                id="{{ $id }}"
                name="{{ $name }}"
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                @if ($error) aria-invalid="true" @endif
                {{ $attributes->except('id')->class([...$control, 'h-12 cursor-pointer appearance-none pr-12 pl-4']) }}
            >{{ $slot }}</select>
            <svg class="pointer-events-none absolute top-1/2 right-4 size-4 -translate-y-1/2 text-violet dark:text-light-violet" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        @else
            <input
                id="{{ $id }}"
                name="{{ $name }}"
                type="{{ $type }}"
                @if (! is_null($value)) value="{{ $value }}" @endif
                @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                @if ($error) aria-invalid="true" @endif
                {{ $attributes->except('id')->class([...$control, 'h-12 px-4', 'pr-18' => $viewable]) }}
            >
        @endif

        @if ($viewable)
            <button
                type="button"
                data-password-toggle
                aria-controls="{{ $id }}"
                aria-pressed="false"
                class="absolute inset-y-0 right-0 flex cursor-pointer items-center rounded-r-md px-4 text-preset-5 text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white"
            >
                <span data-show>Show</span>
                <span data-hide hidden>Hide</span>
                <span class="sr-only">password</span>
            </button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-preset-5 font-normal text-dark-grey">{{ $hint }}</p>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="text-preset-5 text-red-600 dark:text-red-400">{{ $error }}</p>
    @endif
</div>

@if ($viewable)
    @once
        <script>
            (() => {
                if (window.devjobsPasswordToggle) return;
                window.devjobsPasswordToggle = true;

                document.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-password-toggle]');
                    if (!button) return;

                    const input = document.getElementById(button.getAttribute('aria-controls'));
                    const visible = input.type === 'password';
                    input.type = visible ? 'text' : 'password';
                    button.setAttribute('aria-pressed', String(visible));
                    button.querySelector('[data-show]').hidden = visible;
                    button.querySelector('[data-hide]').hidden = !visible;
                });
            })();
        </script>
    @endonce
@endif
