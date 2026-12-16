{{-- Reset password (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
@php
    $passwordRules = \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString();
@endphp

<x-layouts::auth :title="__('Reset password')">
    <x-auth-header :title="__('Choose a new password')" :description="__('Enter it twice, and you’ll be logged in.')" />

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <x-form-field
            name="email"
            type="email"
            :label="__('Email address')"
            :value="request('email')"
            required
            autocomplete="email"
        />

        <x-form-field
            name="password"
            type="password"
            :label="__('New password')"
            required
            autofocus
            autocomplete="new-password"
            :passwordrules="$passwordRules"
            viewable
        />

        <x-form-field
            name="password_confirmation"
            type="password"
            :label="__('Confirm new password')"
            required
            autocomplete="new-password"
            :passwordrules="$passwordRules"
            viewable
        />

        <x-button type="submit" class="w-full" data-test="reset-password-button">{{ __('Reset password') }}</x-button>
    </form>
</x-layouts::auth>
