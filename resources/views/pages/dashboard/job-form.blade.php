<?php

use App\Enums\Contract;
use App\Models\JobListing;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

/*
 * Post a job (dashboard.jobs.create) or edit one (dashboard.jobs.edit).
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

        $this->authorize('create', JobListing::class);
        $this->contract = Contract::FullTime->value;
    }

    public function save(): void
    {
        $this->job
            ? $this->authorize('update', $this->job)
            : $this->authorize('create', JobListing::class);

        $this->validate([
            'title' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:100'],
            'contract' => ['required', Rule::enum(Contract::class)],
            'applyUrl' => ['required', 'url:http,https', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'requirementsContent' => ['required', 'string', 'max:2000'],
            'requirementsItems' => ['required', 'string', 'max:3000', $this->maxItems(...)],
            'roleContent' => ['required', 'string', 'max:2000'],
            'roleItems' => ['required', 'string', 'max:3000', $this->maxItems(...)],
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
            session()->flash('status', __('“:title” is live on the home page.', ['title' => $job->title]));
        }

        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render(): mixed
    {
        return $this->view()->title($this->job ? __('Edit job') : __('Post a job'));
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

<section class="w-full max-w-2xl">
    <flux:heading size="xl" level="1">{{ $job ? __('Edit job') : __('Post a job') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ $job ? __('Changes show on the job page straight away') : __('It appears on the home page as soon as you post it') }}
    </flux:subheading>
    <flux:separator variant="subtle" />

    <form wire:submit="save" class="mt-6 flex flex-col gap-6">
        <flux:input wire:model="title" :label="__('Job title')" placeholder="Senior Software Engineer" required autofocus maxlength="100" />

        <div class="grid gap-6 sm:grid-cols-2">
            <flux:input wire:model="location" :label="__('Location')" placeholder="United Kingdom" required maxlength="100" />

            <flux:select wire:model="contract" :label="__('Contract')">
                @foreach (\App\Enums\Contract::cases() as $option)
                    <flux:select.option :value="$option->value">{{ $option->label() }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>

        <flux:input wire:model="applyUrl" type="url" :label="__('Application link')" placeholder="https://example.com/careers/apply" required maxlength="255"
            :description="__('Where the Apply Now buttons go.')" />

        <flux:textarea wire:model="description" :label="__('Description')" rows="6" required maxlength="5000" />

        <flux:fieldset>
            <flux:legend>{{ __('Requirements') }}</flux:legend>
            <div class="flex flex-col gap-6">
                <flux:textarea wire:model="requirementsContent" :label="__('Introduction')" rows="4" required maxlength="2000" />
                <flux:textarea wire:model="requirementsItems" :label="__('List')" rows="5" required
                    :description="__('One item per line, up to :max. Shown with bullets.', ['max' => $this::MAX_ITEMS])" />
            </div>
        </flux:fieldset>

        <flux:fieldset>
            <flux:legend>{{ __('What you will do') }}</flux:legend>
            <div class="flex flex-col gap-6">
                <flux:textarea wire:model="roleContent" :label="__('Introduction')" rows="4" required maxlength="2000" />
                <flux:textarea wire:model="roleItems" :label="__('List')" rows="5" required
                    :description="__('One item per line, up to :max. Shown numbered.', ['max' => $this::MAX_ITEMS])" />
            </div>
        </flux:fieldset>

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit" data-test="save-job-button">
                {{ $job ? __('Save changes') : __('Post job') }}
            </flux:button>
            <flux:link :href="route('dashboard')" wire:navigate>{{ __('Cancel') }}</flux:link>
        </div>
    </form>
</section>
