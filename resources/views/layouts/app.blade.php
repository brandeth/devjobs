{{--
    Layout for the signed-in pages: the employer dashboard and the settings (not in the designs).

    The site header's violet band with the dashboard menu (<x-dashboard-menu>), and the
    page on a white card hanging over the band, like the company card on job pages:
    24px padding on mobile, 40px from 768px; very-dark-blue in dark mode.

    The card is as wide as the content column (1110px) by default. Forms ask for the
    job page's 730px instead:
        #[Layout('layouts::app', ['width' => 'narrow'])]
--}}
@props([
    'title' => null,
    'width' => 'wide',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title])
    </head>
    <body class="min-h-screen bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header>
            <x-slot:menu>
                <x-dashboard-menu />
            </x-slot:menu>

            <main @class([
                'mx-auto mb-16 w-full rounded-md bg-white p-6 dark:bg-very-dark-blue md:mb-20 md:p-10',
                'max-w-182.5' => $width === 'narrow',
            ])>
                <x-demo-notice />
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
