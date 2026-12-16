{{-- Log in (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
<x-layouts::auth :title="__('Log in')">
    <x-auth-header :title="__('Welcome back')" :description="__('Log in to post jobs and manage your company’s listings.')" />

    <x-auth-session-status :status="session('status')" />

    <x-passkey-verify />

    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-6">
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

        <x-form-field
            name="password"
            type="password"
            :label="__('Password')"
            required
            autocomplete="current-password"
            viewable
        >
            @if (Route::has('password.request'))
                <x-slot:aside>
                    <a href="{{ route('password.request') }}" class="rounded-sm text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white" wire:navigate>
                        {{ __('Forgot password?') }}
                    </a>
                </x-slot:aside>
            @endif
        </x-form-field>

        <x-checkbox name="remember" :label="__('Remember me')" :checked="old('remember')" />

        <x-button type="submit" class="w-full" data-test="login-button">{{ __('Log in') }}</x-button>
    </form>

    @if (Route::has('register'))
        <p class="text-center text-preset-4 text-dark-grey">
            {{ __('New to devjobs?') }}
            <a href="{{ route('register') }}" class="rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white" wire:navigate>
                {{ __('Create an account') }}
            </a>
        </p>
    @endif

    <x-demo-invite />
</x-layouts::auth>
