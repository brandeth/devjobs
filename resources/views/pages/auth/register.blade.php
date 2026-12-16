{{-- Sign up (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
@php
    $passwordRules = \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString();
@endphp

<x-layouts::auth :title="__('Sign up')">
    <x-auth-header :title="__('Create your account')" :description="__('Post jobs for your company and manage them in one place. It’s free.')" />

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
        @csrf

        <x-form-field
            name="name"
            :label="__('Full name')"
            placeholder="Jane Doe"
            required
            autofocus
            autocomplete="name"
        />

        <x-form-field
            name="email"
            type="email"
            :label="__('Work email')"
            placeholder="jane@company.com"
            required
            autocomplete="email"
        />

        <x-form-field
            name="password"
            type="password"
            :label="__('Password')"
            required
            autocomplete="new-password"
            :passwordrules="$passwordRules"
            viewable
        />

        <x-form-field
            name="password_confirmation"
            type="password"
            :label="__('Confirm password')"
            required
            autocomplete="new-password"
            :passwordrules="$passwordRules"
            viewable
        />

        <x-button type="submit" class="w-full" data-test="register-user-button">{{ __('Create account') }}</x-button>
    </form>

    <p class="text-center text-preset-4 text-dark-grey">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}" class="rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white" wire:navigate>
            {{ __('Log in') }}
        </a>
    </p>

    <x-demo-invite />
</x-layouts::auth>
