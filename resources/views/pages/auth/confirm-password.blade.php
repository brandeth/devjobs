{{-- Confirm password (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
<x-layouts::auth :title="__('Confirm password')">
    <x-auth-header
        :title="__('Confirm it’s you')"
        :description="__('This is a secure area. Please confirm your password before continuing.')"
    />

    <x-auth-session-status :status="session('status')" />

    <x-passkey-verify
        options-route="passkey.confirm-options"
        submit-route="passkey.confirm"
        :label="__('Confirm with passkey')"
        :loading-label="__('Confirming...')"
        :separator="__('Or confirm with password')"
    />

    <form method="POST" action="{{ route('password.confirm.store') }}" class="flex flex-col gap-6">
        @csrf

        <x-form-field
            name="password"
            type="password"
            :label="__('Password')"
            required
            autofocus
            autocomplete="current-password"
            viewable
        />

        <x-button type="submit" class="w-full" data-test="confirm-password-button">{{ __('Confirm') }}</x-button>
    </form>
</x-layouts::auth>
