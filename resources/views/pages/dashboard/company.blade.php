<?php

use App\Models\Company;
use App\Rules\NoBlockedWords;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/*
 * The signed-in user's company (not in the designs): name, website, brand color and
 * logo, with a live preview of the company card from the job pages. Creates the
 * company the first time it's saved; a user can post jobs once they have one.
 */
new #[Title('Company')] #[Layout('layouts::app', ['width' => 'narrow'])] class extends Component {
    use WithFileUploads;

    public string $name = '';

    public string $website = '';

    public string $logoBackground = '#5964E0';

    /** A newly chosen logo image, not yet saved. */
    public ?TemporaryUploadedFile $logo = null;

    public bool $removeLogo = false;

    public function mount(): void
    {
        if ($company = $this->company) {
            $this->name = $company->name;
            $this->website = $company->website;
            $this->logoBackground = $company->logo_background ?? $this->logoBackground;
        }
    }

    #[Computed]
    public function company(): ?Company
    {
        return Auth::user()?->company;
    }

    public function save(): void
    {
        // Accept "scoot.com" as well as "https://scoot.com".
        $website = trim($this->website);
        if ($website !== '' && ! Str::contains($website, '://')) {
            $this->website = 'https://'.$website;
        }

        $this->validate([
            'name' => ['required', 'string', 'max:100', new NoBlockedWords],
            'website' => ['required', 'url:http,https', 'max:255', new NoBlockedWords],
            'logoBackground' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            // No SVG: an uploaded SVG can carry scripts.
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024', 'dimensions:max_width=2000,max_height=2000'],
        ], attributes: ['logoBackground' => 'brand color']);

        $user = Auth::user();
        $company = $user->company ?? $user->company()->make();
        $isNew = ! $company->exists;

        $company->fill([
            'name' => trim($this->name),
            'website' => $this->website,
            'logo_background' => strtoupper($this->logoBackground),
        ]);

        $oldLogo = $company->logo;

        if ($this->logo) {
            $company->logo = $this->logo->store(Company::LOGO_DIRECTORY, 'public');
        } elseif ($this->removeLogo) {
            $company->logo = null;
        }

        $company->save();

        // Delete the replaced upload (not a URL or a path the seeder set).
        if ($oldLogo && $oldLogo !== $company->logo && Str::startsWith($oldLogo, Company::LOGO_DIRECTORY.'/')) {
            Storage::disk('public')->delete($oldLogo);
        }

        $this->reset('logo', 'removeLogo');
        unset($this->company);

        if ($isNew) {
            session()->flash('status', __('Company saved. You can post your first job now.'));
            $this->redirectRoute('dashboard', navigate: true);

            return;
        }

        Flux::toast(variant: 'success', text: __('Company saved.'));
    }
}; ?>

@php
    $validColor = preg_match('/^#[0-9a-fA-F]{6}$/', $logoBackground) === 1;
    $previewWebsite = \Illuminate\Support\Str::after(trim($website), '://');
    $control = 'h-12 rounded-md border bg-white px-4 text-preset-4 text-very-dark-blue caret-violet transition-[border-color,box-shadow] outline-none focus:border-violet focus:ring-3 focus:ring-violet/20 dark:bg-midnight dark:text-white';
@endphp

<div class="flex flex-col gap-10">
    <x-auth-header
        :title="__('Company')"
        :description="$this->company ? __('How your company appears on your job pages.') : __('Set up your company to start posting jobs.')"
    />

    {{-- Live preview: the company card from the job pages, smaller --}}
    <figure class="flex flex-col gap-3">
        <figcaption class="text-preset-5 text-dark-grey">{{ __('Preview') }}</figcaption>
        <div class="flex h-24 items-center gap-6 overflow-hidden rounded-md bg-light-grey dark:bg-midnight" data-test="logo-preview">
            <x-company-logo
                :company="$name !== '' ? $name : '?'"
                :logo="$logo?->isPreviewable() ? $logo->temporaryUrl() : ($removeLogo ? null : $this->company?->logo_url)"
                :background="$validColor ? $logoBackground : null"
                letter-class="text-[2.5rem] leading-none font-bold"
                class="size-24"
            />
            <div class="flex min-w-0 flex-col gap-1 pr-6">
                <p class="truncate text-preset-3 text-very-dark-blue dark:text-white">{{ $name !== '' ? $name : __('Your company') }}</p>
                <p class="truncate text-preset-4 text-dark-grey">{{ $previewWebsite !== '' ? $previewWebsite : 'example.com' }}</p>
            </div>
        </div>
    </figure>

    <form wire:submit="save" class="flex flex-col gap-6">
        <x-form-field name="name" :label="__('Company name')" wire:model.live.debounce.300ms="name" required autofocus maxlength="100" />

        <x-form-field
            name="website"
            :label="__('Website')"
            :hint="__('Shown on your job pages, with a Company Site button.')"
            placeholder="https://example.com"
            wire:model.live.debounce.300ms="website"
            required
            maxlength="255"
        />

        {{-- Brand color: a color picker and the same value as hex --}}
        <div class="flex flex-col gap-2">
            <label for="field-logoBackground" class="text-preset-5 text-very-dark-blue dark:text-white">{{ __('Brand color') }}</label>
            <div class="flex items-center gap-3">
                <input
                    type="color"
                    wire:model.live.debounce.150ms="logoBackground"
                    aria-label="{{ __('Pick a brand color') }}"
                    class="h-12 w-16 shrink-0 cursor-pointer rounded-md border border-very-dark-blue/15 bg-white p-1.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:border-white/15 dark:bg-midnight"
                >
                <input
                    id="field-logoBackground"
                    wire:model.live.debounce.400ms="logoBackground"
                    maxlength="7"
                    aria-describedby="field-logoBackground-hint{{ $errors->has('logoBackground') ? ' field-logoBackground-error' : '' }}"
                    @if ($errors->has('logoBackground')) aria-invalid="true" @endif
                    @class([$control, 'w-32 uppercase', 'border-red-500 dark:border-red-400' => $errors->has('logoBackground'), 'border-very-dark-blue/15 dark:border-white/15' => ! $errors->has('logoBackground')])
                >
            </div>
            <p id="field-logoBackground-hint" class="text-preset-5 font-normal text-dark-grey">{{ __('The background behind your logo, as on the job cards.') }}</p>
            @error('logoBackground')
                <p id="field-logoBackground-error" class="text-preset-5 text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Logo: the file input is hidden behind a secondary button --}}
        <div class="flex flex-col gap-2">
            <span id="logo-label" class="text-preset-5 text-very-dark-blue dark:text-white">{{ __('Logo') }}</span>
            <div class="flex flex-wrap items-center gap-4">
                <label class="inline-flex cursor-pointer items-center justify-center rounded-md bg-violet/10 px-5 py-3.5 text-preset-4-bold text-violet transition-colors hover:bg-violet/35 has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-violet dark:bg-white/10 dark:text-white dark:hover:bg-white/25">
                    {{ $logo || $this->company?->logo ? __('Replace image') : __('Choose image') }}
                    <input
                        type="file"
                        wire:model="logo"
                        accept="image/png,image/jpeg,image/webp"
                        aria-labelledby="logo-label"
                        aria-describedby="logo-hint{{ $errors->has('logo') ? ' logo-error' : '' }}"
                        class="sr-only"
                    >
                </label>
                <span class="min-w-0 truncate text-preset-4 text-dark-grey" wire:loading.remove wire:target="logo">
                    {{ $logo ? $logo->getClientOriginalName() : ($this->company?->logo ? __('Current logo') : __('No image yet')) }}
                </span>
                <span class="text-preset-4 text-dark-grey" wire:loading wire:target="logo">{{ __('Uploading…') }}</span>
            </div>
            <p id="logo-hint" class="text-preset-5 font-normal text-dark-grey">{{ __('PNG, JPG or WebP, up to 1 MB. Without one, your first letter is shown.') }}</p>
            @error('logo')
                <p id="logo-error" class="text-preset-5 text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror

            @if (! $logo && $this->company?->logo)
                <x-checkbox name="removeLogo" :label="__('Remove the current logo')" wire:model.live="removeLogo" class="mt-2" />
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-6 border-t border-very-dark-blue/10 pt-8 dark:border-white/10">
            <x-button type="submit" class="max-sm:w-full" data-test="save-company-button" wire:loading.attr="disabled" wire:target="save,logo">
                {{ $this->company ? __('Save') : __('Create company') }}
            </x-button>

            @if ($this->company)
                <a href="{{ route('dashboard') }}" wire:navigate class="rounded-sm text-preset-4-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white">{{ __('Back to your jobs') }}</a>
            @endif
        </div>
    </form>
</div>
