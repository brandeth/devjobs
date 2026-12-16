<?php

use App\Models\Company;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/*
 * The signed-in user's company: name, website, brand color and logo. Creates the
 * company the first time it's saved; a user can post jobs once they have one.
 */
new #[Title('Company')] class extends Component {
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
            'name' => ['required', 'string', 'max:100'],
            'website' => ['required', 'url:http,https', 'max:255'],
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

<section class="w-full max-w-2xl">
    <flux:heading size="xl" level="1">{{ __('Company') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">
        {{ $this->company ? __('How your company appears on your job listings') : __('Set up your company to start posting jobs') }}
    </flux:subheading>
    <flux:separator variant="subtle" />

    <form wire:submit="save" class="mt-6 flex flex-col gap-6">
        <flux:input wire:model="name" :label="__('Company name')" required autofocus maxlength="100" />

        <flux:input wire:model="website" :label="__('Website')" placeholder="https://example.com" required maxlength="255"
            :description="__('Shown on your job pages, with a Company Site button.')" />

        <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
            {{-- Live preview, as on the job cards --}}
            <x-company-logo
                :company="$name !== '' ? $name : '?'"
                :logo="$logo?->isPreviewable() ? $logo->temporaryUrl() : ($removeLogo ? null : $this->company?->logo_url)"
                :background="preg_match('/^#[0-9a-fA-F]{6}$/', $logoBackground) ? $logoBackground : null"
                letter-class="text-[2.5rem] leading-none font-bold"
                class="size-24 rounded-2xl"
                data-test="logo-preview"
            />

            <div class="flex flex-1 flex-col gap-6">
                <flux:field>
                    <flux:label>{{ __('Brand color') }}</flux:label>
                    <flux:description>{{ __('The background behind your logo.') }}</flux:description>
                    <div class="flex items-center gap-3">
                        <input type="color" wire:model.live.debounce.150ms="logoBackground" aria-label="{{ __('Brand color') }}"
                            class="h-10 w-14 cursor-pointer rounded-md border border-zinc-200 bg-white p-1 dark:border-zinc-600 dark:bg-zinc-800">
                        <flux:input wire:model.live.debounce.400ms="logoBackground" class="max-w-32" maxlength="7" aria-label="{{ __('Brand color as hex') }}" />
                    </div>
                    <flux:error name="logoBackground" />
                </flux:field>

                <flux:field>
                    <flux:label>{{ __('Logo') }}</flux:label>
                    <flux:description>{{ __('PNG, JPG or WebP, up to 1 MB. Without one, your first letter is shown.') }}</flux:description>
                    <input type="file" wire:model="logo" accept="image/png,image/jpeg,image/webp"
                        class="text-sm text-zinc-600 file:me-3 file:rounded-md file:border-0 file:bg-zinc-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-zinc-800 hover:file:bg-zinc-200 dark:text-zinc-300 dark:file:bg-zinc-700 dark:file:text-white">
                    <div wire:loading wire:target="logo" class="text-sm text-zinc-500">{{ __('Uploading…') }}</div>
                    <flux:error name="logo" />

                    @if (! $logo && $this->company?->logo)
                        <flux:checkbox wire:model.live="removeLogo" :label="__('Remove the current logo')" class="mt-2" />
                    @endif
                </flux:field>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit" data-test="save-company-button">
                {{ $this->company ? __('Save') : __('Create company') }}
            </flux:button>

            @if ($this->company)
                <flux:link :href="route('dashboard')" wire:navigate>{{ __('Back to your jobs') }}</flux:link>
            @endif
        </div>
    </form>
</section>
