<?php

use App\Models\Company;
use App\Models\JobListing;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/*
 * The dashboard home (not in the designs): the signed-in user's posted jobs, newest
 * first, with links to post, edit, view and delete them. Without a company, it points
 * to the company page. Rows look like the job cards: time and contract, title, and the
 * location in violet.
 */
new #[Title('Your jobs')] class extends Component {
    use WithPagination;

    #[Computed]
    public function company(): ?Company
    {
        return Auth::user()?->company;
    }

    /**
     * @return LengthAwarePaginator<int, JobListing>
     */
    #[Computed]
    public function jobs(): LengthAwarePaginator
    {
        return JobListing::query()
            ->whereBelongsTo($this->company)
            ->latest('posted_at')
            ->orderByDesc('id')
            ->paginate(20);
    }

    public function delete(int $id): void
    {
        $job = JobListing::query()->findOrFail($id);

        $this->authorize('delete', $job);

        $job->delete();
        unset($this->jobs);

        Flux::toast(variant: 'success', text: __('“:title” deleted.', ['title' => $job->title]));
    }
}; ?>

@php
    $link = 'rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white';
@endphp

<div class="flex flex-col gap-8">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <x-auth-header
            :title="__('Your jobs')"
            :description="$this->company ? __('Jobs posted by :company', ['company' => $this->company->name]) : __('Post jobs for your company')"
        />

        @if ($this->company)
            <x-button :href="route('dashboard.jobs.create')" class="max-sm:w-full" wire:navigate data-test="post-job-button">{{ __('Post a job') }}</x-button>
        @endif
    </div>

    <x-auth-session-status :status="session('status')" />

    @if (! $this->company)
        <div class="flex flex-col items-center gap-6 rounded-md border-2 border-dashed border-very-dark-blue/15 px-6 py-12 text-center dark:border-white/15">
            <x-company-logo company="?" class="size-12.5 rounded-2xl" />
            <div class="flex flex-col gap-2">
                <h2 class="text-preset-3 text-very-dark-blue dark:text-white">{{ __('Set up your company first') }}</h2>
                <p class="max-w-100 text-preset-4 text-dark-grey">{{ __('Your jobs are listed under your company, with its name, website and logo.') }}</p>
            </div>
            <x-button :href="route('dashboard.company')" wire:navigate>{{ __('Set up company') }}</x-button>
        </div>
    @elseif ($this->jobs->isEmpty())
        <div class="flex flex-col items-center gap-6 rounded-md border-2 border-dashed border-very-dark-blue/15 px-6 py-12 text-center dark:border-white/15">
            <x-company-logo :company="$this->company->name" :logo="$this->company->logo_url" :background="$this->company->logo_background" class="size-12.5 rounded-2xl" />
            <div class="flex flex-col gap-2">
                <h2 class="text-preset-3 text-very-dark-blue dark:text-white">{{ __('No jobs yet') }}</h2>
                <p class="max-w-100 text-preset-4 text-dark-grey">{{ __('Jobs you post appear on the home page straight away.') }}</p>
            </div>
            <x-button :href="route('dashboard.jobs.create')" wire:navigate>{{ __('Post your first job') }}</x-button>
        </div>
    @else
        <ul class="flex flex-col divide-y divide-very-dark-blue/10 border-y border-very-dark-blue/10 dark:divide-white/10 dark:border-white/10">
            @foreach ($this->jobs as $job)
                <li wire:key="job-{{ $job->id }}" class="flex flex-col gap-6 py-6 md:flex-row md:items-center md:justify-between md:gap-10">
                    <div class="flex min-w-0 flex-col gap-2">
                        <p class="flex items-center gap-3 text-preset-4 text-dark-grey">
                            <time datetime="{{ $job->posted_at->toIso8601String() }}" title="{{ $job->posted_at->toDayDateTimeString() }}">{{ $job->posted_at->diffForHumans(short: true) }}</time>
                            <span class="size-1 rounded-full bg-dark-grey" aria-hidden="true"></span>
                            <span>{{ $job->contract->label() }}</span>
                        </p>
                        <h2 class="text-preset-3 text-very-dark-blue dark:text-white">
                            <a href="{{ route('jobs.show', $job) }}" class="rounded-sm transition-colors hover:text-dark-grey focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet">{{ $job->title }}</a>
                        </h2>
                        <p class="text-preset-5 text-violet dark:text-light-violet">{{ $job->location }}</p>
                    </div>

                    <div class="flex shrink-0 gap-3">
                        <x-button variant="secondary" :href="route('dashboard.jobs.edit', $job)" class="max-sm:flex-1" wire:navigate>
                            {{ __('Edit') }}<span class="sr-only"> {{ $job->title }}</span>
                        </x-button>
                        <x-button
                            variant="secondary"
                            class="hover:bg-red-500/15 hover:text-red-600 max-sm:flex-1 dark:hover:bg-red-400/20 dark:hover:text-red-300"
                            wire:click="delete({{ $job->id }})"
                            wire:confirm="{{ __('Delete “:title”? This can’t be undone.', ['title' => $job->title]) }}"
                        >
                            {{ __('Delete') }}<span class="sr-only"> {{ $job->title }}</span>
                        </x-button>
                    </div>
                </li>
            @endforeach
        </ul>

        @if ($this->jobs->hasPages())
            <nav aria-label="{{ __('Pages') }}" class="flex items-center justify-between gap-6 text-preset-4 text-dark-grey">
                <span>{{ __('Showing :from–:to of :total', ['from' => $this->jobs->firstItem(), 'to' => $this->jobs->lastItem(), 'total' => $this->jobs->total()]) }}</span>
                <span class="flex gap-6">
                    @unless ($this->jobs->onFirstPage())
                        <button type="button" wire:click="previousPage" class="cursor-pointer {{ $link }}">{{ __('Previous') }}</button>
                    @endunless
                    @if ($this->jobs->hasMorePages())
                        <button type="button" wire:click="nextPage" class="cursor-pointer {{ $link }}">{{ __('Next') }}</button>
                    @endif
                </span>
            </nav>
        @endif
    @endif
</div>
