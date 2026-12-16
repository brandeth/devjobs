{{--
    Layout for the sign-in, sign-up and other account pages (not in the designs).

    The site header's violet band, with the page's card hanging over it the way the
    company card does on job pages: 460px wide at most (full width on mobile, with
    24px margins), 24px padding on mobile and 40px from 768px. The header's own
    Log in / Sign up links are left out, since they'd point at these pages.
    Light-grey page, or midnight in dark mode.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header :account-links="false">
            <main class="mx-auto mb-16 flex w-full max-w-115 flex-col gap-8 rounded-md bg-white p-6 dark:bg-very-dark-blue md:mb-20 md:p-10">
                {{ $slot }}
            </main>
        </x-site-header>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
