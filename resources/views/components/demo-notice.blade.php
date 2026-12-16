{{--
    Notice at the top of every dashboard page for a demo account (not in the designs):
    what they see is private and when it's deleted. Renders nothing for real accounts.
--}}
@php
    $user = auth()->user();
@endphp

@if ($user?->isDemo())
    <div class="mb-8 flex gap-3 rounded-md bg-violet/10 px-5 py-4 text-preset-4 text-very-dark-blue dark:bg-white/10 dark:text-white" data-test="demo-notice">
        <svg class="mt-0.5 size-5 shrink-0 text-violet dark:text-light-violet" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <circle cx="10" cy="10" r="7.25" stroke="currentColor" stroke-width="1.5" />
            <path d="M10 9v4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
            <circle cx="10" cy="6.5" r="1" fill="currentColor" />
        </svg>
        <p>
            <strong class="font-bold">{{ __('You’re using a demo account.') }}</strong>
            {{ __('Only you can see your company and jobs. Everything is deleted when you log out, or in :time.', [
                'time' => $user->demo_expires_at?->diffForHumans(syntax: \Carbon\CarbonInterface::DIFF_ABSOLUTE),
            ]) }}
        </p>
    </div>
@endif
