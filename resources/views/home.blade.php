{{--
    Home page (designs: "Home - Desktop - Light", "Home - Tablet - Light" and "Home - Mobile - Light").

    Header with search filters, then the job listings grid and a Load More button.
    Data comes from HomeController: $jobs (already filtered and limited) and
    $loadMoreUrl (null when every matching job is shown).

    Desktop (lg): the 1110px content column is centered; the grid starts 80px below the
    search filters, and 104px of space follows Load More.
    Tablet (md): the grid has 29px side margins (710px wide at 768px, so slightly wider
    than the header's 689px, as designed), starts 45px below the search filters, and
    65px of space follows Load More.
    Mobile: 24px side margins; the cards stack 24px apart, starting 32px below the search
    bar; Load More sits 40px below them, and 58px of space follows it.
    On tablet and desktop Load More sits 56px below the grid.
    The page is light-grey, or midnight in dark mode.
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

        <main class="px-6 pt-8 pb-14.5 md:px-7.25 md:pt-11.25 md:pb-16.25 lg:px-10 lg:pt-20 lg:pb-26">
            <h1 class="sr-only">Developer jobs</h1>

            <div class="mx-auto flex max-w-277.5 flex-col items-center gap-10 md:gap-14">
                <x-job-listing :jobs="$jobs" class="w-full" />

                @if ($loadMoreUrl)
                    <x-button :href="$loadMoreUrl">Load More</x-button>
                @endif
            </div>
        </main>
    </body>
</html>
