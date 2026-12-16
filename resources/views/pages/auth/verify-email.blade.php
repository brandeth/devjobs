{{-- Verify email (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
<x-layouts::auth :title="__('Email verification')">
    <x-auth-header
        :title="__('Check your email')"
        :description="__('We’ve sent you a link to verify your email address. Click it to start posting jobs.')"
    />

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status :status="__('A new verification link has been sent to the email address you signed up with.')" />
    @endif

    <div class="flex flex-col items-center gap-6">
        <form method="POST" action="{{ route('verification.send') }}" class="w-full">
            @csrf
            <x-button type="submit" class="w-full">{{ __('Resend verification email') }}</x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="cursor-pointer text-preset-4 rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white" data-test="logout-button">
                {{ __('Log out') }}
            </button>
        </form>
    </div>
</x-layouts::auth>
