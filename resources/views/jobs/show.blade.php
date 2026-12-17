{{--
    Job details page (designs: "Detail - Desktop/Tablet/Mobile - Light"). Route: jobs.show.

    Data: $job, an App\Models\JobListing with its company loaded.

    Desktop layout, all in a centered 730px column (max-w-182.5):
    - Header band with the company card (140px tall) hanging 100px below it.
    - 32px below the card, the job: 44px padding; the job header (meta, title, location
      and Apply Now), then 40px below it the description, Requirements and What You Will
      Do, 44px apart, each with a 24px gap between heading, text and list.
    - 80px below the job, a 96px white bar across the page with the title, company and
      Apply Now again.
    Tablet (design: "Detail - Tablet - Light"): the same layout with 40px side margins
    (689px wide at 768px), and 53px between the job and the apply bar.
    Mobile (design: "Detail - Mobile - Light"), 24px side margins:
    - The company card is centered, with a 50×50 logo half above it (like the job
      cards), then the name, the site and Company Site.
    - 24px below it, the job: 40px × 24px padding; a 20px title and a full-width Apply
      Now 56px below the location; sections 56px apart, 32px between text and list.
    - 64px below the job, the 96px apply bar with only a full-width Apply Now.
--}}
@php
    $company = $job->company;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'title' => $job->title.' at '.$company->name,
            'description' => \Illuminate\Support\Str::limit($job->description, 155),
        ])
    </head>
    <body class="flex min-h-screen flex-col bg-light-grey font-sans text-very-dark-blue antialiased dark:bg-midnight dark:text-white">
        <x-site-header>
            {{--
                Company card. Mobile: centered, 50×50 logo half above the card (25px).
                md and up: 140×140 logo square on the left, name and site, Company Site on the right.
                The logo is drawn at twice its file's size there (Scoot: 81×23), capped at 80% of the square.
                From md the card has no background of its own: the logo and the text side each paint
                their half, so no white layer sits under the logo's rounded corners and shows as a
                light line along them.
            --}}
            <div class="mx-auto mt-6.25 flex w-full max-w-182.5 flex-col items-center gap-6 rounded-md bg-white px-8 pb-8.25 text-center dark:bg-very-dark-blue md:mt-0 md:h-35 md:flex-row md:gap-0 md:bg-transparent md:p-0 md:text-left md:dark:bg-transparent">
                <x-company-logo
                    :company="$company->name"
                    :logo="$company->logo_url"
                    :background="$company->logo_background"
                    letter-class="text-preset-3 md:text-[3rem] md:leading-none"
                    image-class="md:max-h-[40%] md:max-w-[40%] md:scale-200"
                    class="-mt-6.25 size-12.5 rounded-2xl md:mt-0 md:size-35 md:rounded-l-md md:rounded-r-none"
                />

                <div class="flex flex-col items-center gap-4 md:flex-1 md:flex-row md:justify-between md:self-stretch md:rounded-r-md md:bg-white md:pr-10 md:pl-10 lg:pr-10.75 md:dark:bg-very-dark-blue">
                    <div class="flex flex-col gap-2 md:gap-1.5">
                        <p class="text-preset-3 text-very-dark-blue dark:text-white md:text-preset-2">{{ $company->name }}</p>
                        <p class="text-preset-4 text-dark-grey">{{ $company->website_label }}</p>
                    </div>

                    <x-button variant="secondary" :href="$company->website">Company Site</x-button>
                </div>
            </div>
        </x-site-header>

        <main class="flex-1 px-6 pt-6 pb-16 md:px-10 md:pt-8 md:pb-13.25 lg:pb-20">
            @if ($job->isPrivate())
                {{-- A demo account's job: only its owner gets this far (JobController). --}}
                <p class="mx-auto mb-6 flex max-w-182.5 items-center gap-3 rounded-md bg-violet/10 px-6 py-4 text-preset-4 text-very-dark-blue dark:bg-white/10 dark:text-white md:mb-8" data-test="private-job-notice">
                    <svg class="size-5 shrink-0 text-violet dark:text-light-violet" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <rect x="3.75" y="8.75" width="12.5" height="8.5" rx="1.5" stroke="currentColor" stroke-width="1.5" />
                        <path d="M6.75 8.75V6.5a3.25 3.25 0 0 1 6.5 0v2.25" stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span><strong class="font-bold">{{ __('Only you can see this job.') }}</strong> {{ __('It’s part of your demo, so it isn’t on the public board.') }}</span>
                </p>
            @endif

            <article class="mx-auto flex max-w-182.5 flex-col gap-8 rounded-md bg-white px-6 py-10 dark:bg-very-dark-blue md:gap-10 md:p-11">
                <header class="flex flex-col gap-14 md:flex-row md:items-center md:justify-between md:gap-5.5">
                    <div class="flex flex-col gap-1 md:gap-1.5">
                        <p class="flex items-center gap-3 text-preset-4 text-dark-grey">
                            <time datetime="{{ $job->posted_at->toIso8601String() }}">{{ $job->posted_at->diffForHumans(short: true) }}</time>
                            <span class="size-1 rounded-full bg-dark-grey" aria-hidden="true"></span>
                            <span>{{ $job->contract->label() }}</span>
                        </p>
                        <h1 class="text-preset-3 text-very-dark-blue dark:text-white md:text-preset-1">{{ $job->title }}</h1>
                        <p class="text-preset-5 text-violet">{{ $job->location }}</p>
                    </div>

                    <x-button :href="$job->apply_url" class="max-md:w-full">Apply Now</x-button>
                </header>

                <div class="flex flex-col gap-14 text-preset-4 text-dark-grey md:gap-11">
                    <p>{{ $job->description }}</p>

                    <section aria-labelledby="requirements-title" class="flex flex-col gap-6">
                        <h2 id="requirements-title" class="text-preset-3 text-very-dark-blue dark:text-white">Requirements</h2>
                        <p>{{ $job->requirements['content'] }}</p>
                        {{-- Violet 4px dots 10px down, text 36px in; 32px above the list on mobile --}}
                        <ul class="flex flex-col gap-2 max-md:mt-2">
                            @foreach ($job->requirements['items'] as $item)
                                <li class="relative pl-9">
                                    <span class="absolute top-2.5 left-0 size-1 rounded-full bg-violet" aria-hidden="true"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section aria-labelledby="role-title" class="flex flex-col gap-6">
                        <h2 id="role-title" class="text-preset-3 text-very-dark-blue dark:text-white">What You Will Do</h2>
                        <p>{{ $job->role['content'] }}</p>
                        {{-- Bold violet numbers, text 36px in; 32px above the list on mobile --}}
                        <ol class="flex flex-col gap-2 max-md:mt-2">
                            @foreach ($job->role['items'] as $item)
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

        {{-- Apply bar: 96px tall; on mobile it holds only a full-width Apply Now --}}
        <footer class="bg-white px-6 dark:bg-very-dark-blue md:px-10">
            <div class="mx-auto flex h-24 max-w-182.5 items-center justify-between gap-6">
                <div class="flex flex-col gap-1.5 max-md:hidden">
                    <p class="text-preset-3 text-very-dark-blue dark:text-white">{{ $job->title }}</p>
                    <p class="text-preset-4 text-dark-grey">{{ $company->name }}</p>
                </div>

                <x-button :href="$job->apply_url" class="max-md:w-full">Apply Now</x-button>
            </div>
        </footer>
    </body>
</html>
