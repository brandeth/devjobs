{{--
    Job details page (design: "Detail - Desktop - Light"). Route: jobs.show.

    Data: $job from JobController (see App\Support\SampleJobs for its keys).

    Desktop layout, all in a centered 730px column (max-w-182.5):
    - Header band with the company card (140px tall) hanging 100px below it.
    - 32px below the card, the job: 44px padding; the job header (meta, title, location
      and Apply Now), then 40px below it the description, Requirements and What You Will
      Do, 44px apart, each with a 24px gap between heading, text and list.
    - 80px below the job, a 96px white bar across the page with the title, company and
      Apply Now again.
    Tablet (design: "Detail - Tablet - Light"): the same layout with 40px side margins
    (689px wide at 768px), and 53px between the job and the apply bar.
    No mobile design yet: below 768px the company card and the job header stack, which
    is an assumption.
--}}
@php
    $postedAt = $job['posted_at'];
    $website = \Illuminate\Support\Str::after($job['website'], '://');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $job['title'].' at '.$job['company']])
    </head>
    <body class="flex min-h-screen flex-col bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header>
            {{-- Company card: logo square on the left, name and site, Company Site button --}}
            <div class="mx-auto flex w-full max-w-182.5 flex-col overflow-hidden rounded-md bg-white dark:bg-very-dark-blue md:h-35 md:flex-row md:items-center md:gap-10">
                <x-company-logo
                    :company="$job['company']"
                    :logo="$job['logo'] ?? null"
                    :background="$job['logo_background']"
                    letter-class="text-[3rem] leading-none font-bold"
                    class="h-35 w-full md:w-35"
                />

                <div class="flex flex-col items-start gap-6 p-6 md:flex-1 md:flex-row md:items-center md:justify-between md:py-0 md:pr-10 md:pl-0 lg:pr-10.75">
                    <div class="flex flex-col gap-1.5">
                        <p class="text-preset-2 text-very-dark-blue dark:text-white">{{ $job['company'] }}</p>
                        <p class="text-preset-4 text-dark-grey">{{ $website }}</p>
                    </div>

                    <x-button variant="secondary" :href="$job['website']">Company Site</x-button>
                </div>
            </div>
        </x-site-header>

        <main class="flex-1 px-6 pt-8 pb-20 md:px-10 md:pb-13.25 lg:pb-20">
            <article class="mx-auto flex max-w-182.5 flex-col gap-10 rounded-md bg-white p-6 dark:bg-very-dark-blue md:p-11">
                <header class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between md:gap-5.5">
                    <div class="flex flex-col gap-1.5">
                        <p class="flex items-center gap-3 text-preset-4 text-dark-grey">
                            <time datetime="{{ $postedAt->toIso8601String() }}">{{ $postedAt->diffForHumans(short: true) }}</time>
                            <span class="size-1 rounded-full bg-dark-grey" aria-hidden="true"></span>
                            <span>{{ $job['contract'] }}</span>
                        </p>
                        <h1 class="text-preset-1 text-very-dark-blue dark:text-white">{{ $job['title'] }}</h1>
                        <p class="text-preset-5 text-violet">{{ $job['location'] }}</p>
                    </div>

                    <x-button :href="$job['apply_url']" class="max-md:w-full">Apply Now</x-button>
                </header>

                <div class="flex flex-col gap-11 text-preset-4 text-dark-grey">
                    <p>{{ $job['description'] }}</p>

                    <section aria-labelledby="requirements-title" class="flex flex-col gap-6">
                        <h2 id="requirements-title" class="text-preset-3 text-very-dark-blue dark:text-white">Requirements</h2>
                        <p>{{ $job['requirements']['content'] }}</p>
                        {{-- Violet 4px dots, text 36px in --}}
                        <ul class="flex flex-col gap-2">
                            @foreach ($job['requirements']['items'] as $item)
                                <li class="relative pl-9">
                                    <span class="absolute top-2.75 left-0 size-1 rounded-full bg-violet" aria-hidden="true"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section aria-labelledby="role-title" class="flex flex-col gap-6">
                        <h2 id="role-title" class="text-preset-3 text-very-dark-blue dark:text-white">What You Will Do</h2>
                        <p>{{ $job['role']['content'] }}</p>
                        {{-- Bold violet numbers, text 36px in --}}
                        <ol class="flex flex-col gap-2">
                            @foreach ($job['role']['items'] as $item)
                                <li class="relative pl-9">
                                    <span class="absolute left-0 font-bold text-violet" aria-hidden="true">{{ $loop->iteration }}</span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ol>
                    </section>
                </div>
            </article>
        </main>

        {{-- Apply bar: 96px tall on desktop --}}
        <footer class="bg-white px-6 dark:bg-very-dark-blue md:px-10">
            <div class="mx-auto flex max-w-182.5 items-center justify-between gap-6 py-6 md:h-24 md:py-0">
                <div class="flex flex-col gap-1.5 max-md:hidden">
                    <p class="text-preset-3 text-very-dark-blue dark:text-white">{{ $job['title'] }}</p>
                    <p class="text-preset-4 text-dark-grey">{{ $job['company'] }}</p>
                </div>

                <x-button :href="$job['apply_url']" class="max-md:w-full">Apply Now</x-button>
            </div>
        </footer>
    </body>
</html>
