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
 * The dashboard home: the signed-in user's posted jobs, newest first, with links to
 * post, edit, view and delete them. Without a company, it points to the company page.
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

<section class="w-full">
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">{{ __('Your jobs') }}</flux:heading>
            <flux:subheading size="lg">
                {{ $this->company ? __('Jobs posted by :company', ['company' => $this->company->name]) : __('Post jobs for your company') }}
            </flux:subheading>
        </div>

        @if ($this->company)
            <flux:button variant="primary" icon="plus" :href="route('dashboard.jobs.create')" wire:navigate data-test="post-job-button">
                {{ __('Post a job') }}
            </flux:button>
        @endif
    </div>

    <flux:separator variant="subtle" class="mb-6" />

    @if (session('status'))
        <flux:callout variant="success" icon="check-circle" :heading="session('status')" class="mb-6" />
    @endif

    @if (! $this->company)
        <flux:callout icon="building-office" :heading="__('Set up your company first')">
            <flux:callout.text>{{ __('Your jobs are listed under your company, with its name, website and logo.') }}</flux:callout.text>
            <x-slot name="actions">
                <flux:button variant="primary" :href="route('dashboard.company')" wire:navigate>{{ __('Set up company') }}</flux:button>
            </x-slot>
        </flux:callout>
    @elseif ($this->jobs->isEmpty())
        <flux:callout icon="briefcase" :heading="__('No jobs yet')">
            <flux:callout.text>{{ __('Jobs you post appear on the home page straight away.') }}</flux:callout.text>
        </flux:callout>
    @else
        <flux:table :paginate="$this->jobs">
            <flux:table.columns>
                <flux:table.column>{{ __('Job') }}</flux:table.column>
                <flux:table.column class="max-md:hidden">{{ __('Contract') }}</flux:table.column>
                <flux:table.column class="max-sm:hidden">{{ __('Posted') }}</flux:table.column>
                <flux:table.column><span class="sr-only">{{ __('Actions') }}</span></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->jobs as $job)
                    <flux:table.row :key="$job->id">
                        <flux:table.cell class="whitespace-normal">
                            <flux:link :href="route('jobs.show', $job)" variant="ghost" class="font-medium">{{ $job->title }}</flux:link>
                            <flux:text>{{ $job->location }}</flux:text>
                        </flux:table.cell>
                        <flux:table.cell class="max-md:hidden">
                            <flux:badge size="sm" inset="top bottom">{{ $job->contract->label() }}</flux:badge>
                        </flux:table.cell>
                        <flux:table.cell class="max-sm:hidden">
                            <time datetime="{{ $job->posted_at->toIso8601String() }}" title="{{ $job->posted_at->toDayDateTimeString() }}">
                                {{ $job->posted_at->diffForHumans() }}
                            </time>
                        </flux:table.cell>
                        <flux:table.cell align="end">
                            <div class="flex justify-end gap-1">
                                <flux:button size="sm" variant="ghost" icon="pencil-square" :href="route('dashboard.jobs.edit', $job)" wire:navigate>
                                    {{ __('Edit') }}
                                </flux:button>
                                <flux:button size="sm" variant="ghost" icon="trash"
                                    wire:click="delete({{ $job->id }})"
                                    wire:confirm="{{ __('Delete “:title”? This can’t be undone.', ['title' => $job->title]) }}"
                                    :aria-label="__('Delete :title', ['title' => $job->title])"
                                />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</section>
