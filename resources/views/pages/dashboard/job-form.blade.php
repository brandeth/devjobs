<?php

use App\Enums\Contract;
use App\Models\JobListing;
use App\Rules\NoBlockedWords;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Component;

/*
 * Post a job (dashboard.jobs.create) or edit one (dashboard.jobs.edit). Not in the
 * designs: the fields follow the job page's order, on the dashboard's narrow card.
 *
 * The requirements and responsibilities lists are typed one item per line.
 * A new job is posted straight away: posted_at is set to now.
 */
new class extends Component {
    /** Lists hold at most this many items. */
    public const MAX_ITEMS = 10;

    public ?JobListing $job = null;

    public string $title = '';

    public string $location = '';

    public string $contract = '';

    public string $applyUrl = '';

    public string $description = '';

    public string $requirementsContent = '';

    public string $requirementsItems = '';

    public string $roleContent = '';

    public string $roleItems = '';

    public function mount(?JobListing $job = null): void
    {
        if ($job?->exists) {
            $this->authorize('update', $job);

            $this->job = $job;
            $this->title = $job->title;
            $this->location = $job->location;
            $this->contract = $job->contract->value;
            $this->applyUrl = $job->apply_url;
            $this->description = $job->description;
            $this->requirementsContent = $job->requirements['content'];
            $this->requirementsItems = implode("\n", $job->requirements['items']);
            $this->roleContent = $job->role['content'];
            $this->roleItems = implode("\n", $job->role['items']);

            return;
        }

        // Posting needs a company; send users without one to set it up.
        if (! Auth::user()?->company) {
            $this->redirectRoute('dashboard.company', navigate: true);

            return;
        }

        // A demo account at its job limit: say why, instead of a 403 page.
        $response = Gate::inspect('create', JobListing::class);
        if ($response->denied()) {
            session()->flash('status', $response->message());
            $this->redirectRoute('dashboard', navigate: true);

            return;
        }

        $this->contract = Contract::FullTime->value;
    }

    public function save(): void
    {
        $this->job
            ? $this->authorize('update', $this->job)
            : $this->authorize('create', JobListing::class);

        $this->validate([
            'title' => ['required', 'string', 'max:100', new NoBlockedWords],
            'location' => ['required', 'string', 'max:100', new NoBlockedWords],
            'contract' => ['required', Rule::enum(Contract::class)],
            'applyUrl' => ['required', 'url:http,https', 'max:255', new NoBlockedWords],
            'description' => ['required', 'string', 'max:5000', new NoBlockedWords],
            'requirementsContent' => ['required', 'string', 'max:2000', new NoBlockedWords],
            'requirementsItems' => ['required', 'string', 'max:3000', $this->maxItems(...), new NoBlockedWords],
            'roleContent' => ['required', 'string', 'max:2000', new NoBlockedWords],
            'roleItems' => ['required', 'string', 'max:3000', $this->maxItems(...), new NoBlockedWords],
        ], attributes: [
            'applyUrl' => 'application link',
            'requirementsContent' => 'requirements',
            'requirementsItems' => 'requirements list',
            'roleContent' => 'responsibilities',
            'roleItems' => 'responsibilities list',
        ]);

        $attributes = [
            'title' => trim($this->title),
            'location' => trim($this->location),
            'contract' => Contract::from($this->contract),
            'apply_url' => $this->applyUrl,
            'description' => trim($this->description),
            'requirements' => ['content' => trim($this->requirementsContent), 'items' => $this->lines($this->requirementsItems)],
            'role' => ['content' => trim($this->roleContent), 'items' => $this->lines($this->roleItems)],
        ];

        if ($this->job) {
            $this->job->update($attributes);
            session()->flash('status', __('“:title” updated.', ['title' => $this->job->title]));
        } else {
            $job = Auth::user()->company->jobListings()->create([...$attributes, 'posted_at' => now()]);
            session()->flash('status', Auth::user()->isDemo()
                ? __('“:title” is posted. Only you can see it on the board.', ['title' => $job->title])
                : __('“:title” is live on the home page.', ['title' => $job->title]));
        }

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(): mixed
    {
        return $this->view()
            ->title($this->job ? __('Edit job') : __('Post a job'))
            ->layoutData(['width' => 'narrow']);
    }

    /** @param  Closure(string): void  $fail */
    private function maxItems(string $attribute, mixed $value, Closure $fail): void
    {
        if (count($this->lines((string) $value)) > self::MAX_ITEMS) {
            $fail(__('The :attribute can have at most :max items.', ['max' => self::MAX_ITEMS]));
        }
    }

    /**
     * One item per non-blank line, without list markers people tend to type ("- ", "1. ").
     *
     * @return list<string>
     */
    private function lines(string $text): array
    {
        return collect(preg_split('/\R/', $text) ?: [])
            ->map(fn (string $line) => trim((string) preg_replace('/^\s*(?:[-*•]|\d+[.)])\s+/u', '', $line)))
            ->filter(fn (string $line) => $line !== '')
            ->values()
            ->all();
    }
}; ?>

<div class="flex flex-col gap-10">
    <x-auth-header
        :title="$job ? __('Edit job') : __('Post a job')"
        :description="$job ? __('Changes show on the job page straight away.') : __('It appears on the home page as soon as you post it.')"
    />

    <form wire:submit="save" class="flex flex-col gap-10">
        <section class="flex flex-col gap-6">
            <x-form-field name="title" :label="__('Job title')" wire:model="title" placeholder="Senior Software Engineer" required autofocus maxlength="100" />

            <div class="grid gap-6 sm:grid-cols-2">
                <x-form-field name="location" :label="__('Location')" wire:model="location" placeholder="United Kingdom" required maxlength="100" />

                <x-form-field name="contract" type="select" :label="__('Contract')" wire:model="contract">
                    @foreach (\App\Enums\Contract::cases() as $option)
                        <option value="{{ $option->value }}">{{ $option->label() }}</option>
                    @endforeach
                </x-form-field>
            </div>

            <x-form-field
                name="applyUrl"
                type="url"
                :label="__('Application link')"
                :hint="__('Where the Apply Now buttons go.')"
                wire:model="applyUrl"
                placeholder="https://example.com/careers/apply"
                required
                maxlength="255"
            />

            <x-form-field name="description" type="textarea" :label="__('Description')" wire:model="description" rows="6" required maxlength="5000" />
        </section>

        <section aria-labelledby="requirements-heading" class="flex flex-col gap-6 border-t border-very-dark-blue/10 pt-10 dark:border-white/10">
            <h2 id="requirements-heading" class="text-preset-3 text-very-dark-blue dark:text-white">{{ __('Requirements') }}</h2>
            <x-form-field name="requirementsContent" type="textarea" :label="__('Introduction')" wire:model="requirementsContent" rows="4" required maxlength="2000" />
            <x-form-field
                name="requirementsItems"
                type="textarea"
                :label="__('List')"
                :hint="__('One item per line, up to :max. Shown with violet bullets.', ['max' => $this::MAX_ITEMS])"
                wire:model="requirementsItems"
                rows="5"
                required
            />
        </section>

        <section aria-labelledby="role-heading" class="flex flex-col gap-6 border-t border-very-dark-blue/10 pt-10 dark:border-white/10">
            <h2 id="role-heading" class="text-preset-3 text-very-dark-blue dark:text-white">{{ __('What You Will Do') }}</h2>
            <x-form-field name="roleContent" type="textarea" :label="__('Introduction')" wire:model="roleContent" rows="4" required maxlength="2000" />
            <x-form-field
                name="roleItems"
                type="textarea"
                :label="__('List')"
                :hint="__('One item per line, up to :max. Shown numbered.', ['max' => $this::MAX_ITEMS])"
                wire:model="roleItems"
                rows="5"
                required
            />
        </section>

        <div class="flex flex-wrap items-center gap-6 border-t border-very-dark-blue/10 pt-8 dark:border-white/10">
            <x-button type="submit" class="max-sm:w-full" data-test="save-job-button" wire:loading.attr="disabled" wire:target="save">
                {{ $job ? __('Save changes') : __('Post job') }}
            </x-button>
            <a href="{{ route('dashboard') }}" wire:navigate class="rounded-sm text-preset-4-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white">{{ __('Cancel') }}</a>
        </div>
    </form>
</div>
