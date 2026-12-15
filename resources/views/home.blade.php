{{--
    Home page (design: "Home - Desktop - Light").

    Header with search filters, then the job listings grid and a Load More button.
    Data comes from HomeController: $jobs (already filtered and limited) and
    $loadMoreUrl (null when every matching job is shown).

    Layout on desktop: the 1110px content column is centered; the grid starts 80px
    below the search filters, Load More sits 56px below the grid, and 104px of space
    follows it. The page is light-grey, or midnight in dark mode.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header>
            <x-search-filters :action="route('home')" />
        </x-site-header>

        <main class="px-6 pt-20 pb-26 md:px-10">
            <h1 class="sr-only">Developer jobs</h1>

            <div class="mx-auto flex max-w-277.5 flex-col items-center gap-14">
                <x-job-listing :jobs="$jobs" class="w-full" />

                @if ($loadMoreUrl)
                    <x-button :href="$loadMoreUrl">Load More</x-button>
                @endif
            </div>
        </main>
    </body>
</html>
