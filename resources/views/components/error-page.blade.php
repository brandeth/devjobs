{{--
    Error page (not in the designs), used by the views in resources/views/errors.

    Usage:
        <x-error-page code="404" title="We couldn't find that page" message="…" />

    The site header's violet band with a card hanging over it, like the account pages:
    the status code large in violet, a heading, a line of explanation, and a
    "Back to all jobs" button (pass a slot to use other buttons).

    It's kept free of anything that could fail while the app is failing: no account
    links (they'd look up the signed-in user, and a 404 from an unknown URL has no
    session anyway), no Livewire or Flux scripts, no database. The theme toggle
    still works, through its own small script.
--}}
@props([
    'code',
    'title',
    'message',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
        <meta name="robots" content="noindex" />
    </head>
    <body class="min-h-screen bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header :account-links="false">
            <main class="mx-auto mb-16 flex w-full max-w-115 flex-col items-center rounded-md bg-white p-6 text-center dark:bg-very-dark-blue md:mb-20 md:p-10" data-test="error-page">
                <p class="text-[5rem] leading-none font-bold text-violet md:text-[6rem]" aria-hidden="true">{{ $code }}</p>
                <h1 class="mt-6 text-preset-1 text-very-dark-blue dark:text-white">
                    <span class="sr-only">{{ __('Error :code:', ['code' => $code]) }}</span>
                    {{ $title }}
                </h1>
                <p class="mt-3 text-preset-4 text-dark-grey">{{ $message }}</p>

                <div class="mt-8 flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:justify-center">
                    @if ($slot->isEmpty())
                        <x-button :href="url('/')">{{ __('Back to all jobs') }}</x-button>
                    @else
                        {{ $slot }}
                    @endif
                </div>
            </main>
        </x-site-header>
    </body>
</html>
