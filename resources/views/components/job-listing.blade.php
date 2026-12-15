{{--
    Job listing: a responsive grid of <x-job-listing-card>s.

    Usage:
        <x-job-listing :jobs="$jobs" />

    Each job can be an array or an object (such as an Eloquent model) with:
    title, company, location, contract, posted_at, and optionally logo,
    logo_background and url.
--}}
@props([
    'jobs' => [],
    'empty' => 'No jobs match your search.',
])

@if (count($jobs))
    <ul {{ $attributes->class('grid gap-x-2.5 gap-y-6 md:grid-cols-2 md:gap-y-10 lg:grid-cols-3 lg:gap-x-7.5') }}>
        @foreach ($jobs as $job)
            <li class="flex flex-col">
                <x-job-listing-card
                    class="flex-1"
                    :title="data_get($job, 'title')"
                    :company="data_get($job, 'company')"
                    :location="data_get($job, 'location')"
                    :contract="data_get($job, 'contract')"
                    :posted-at="data_get($job, 'posted_at')"
                    :logo="data_get($job, 'logo')"
                    :logo-background="data_get($job, 'logo_background')"
                    :href="data_get($job, 'url')"
                />
            </li>
        @endforeach
    </ul>
@else
    <p {{ $attributes->class('text-preset-4 text-dark-grey') }}>{{ $empty }}</p>
@endif
