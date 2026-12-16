{{-- Forgot password (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
<x-layouts::auth :title="__('Forgot password')">
    <x-auth-header :title="__('Forgot your password?')" :description="__('Enter your email and we’ll send you a link to choose a new one.')" />

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
        @csrf

        <x-form-field
            name="email"
            type="email"
            :label="__('Email address')"
            placeholder="email@example.com"
            required
            autofocus
            autocomplete="email"
        />

        <x-button type="submit" class="w-full" data-test="email-password-reset-link-button">{{ __('Email reset link') }}</x-button>
    </form>

    <p class="text-center text-preset-4 text-dark-grey">
        {{ __('Remembered it?') }}
        <a href="{{ route('login') }}" class="rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white" wire:navigate>{{ __('Log in') }}</a>
    </p>
</x-layouts::auth>
