{{--
    Layout for the public job board's Livewire pages (the home page).
    Light-grey page, or midnight in dark mode.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title ?? null])
    </head>
    <body class="min-h-screen bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        {{ $slot }}
    </body>
</html>
