@props([
    'optionsRoute' => 'passkey.login-options',
    'submitRoute' => 'passkey.login',
    'label' => __('Sign in with a passkey'),
    'loadingLabel' => __('Authenticating...'),
    'separator' => __('Or continue with email'),
])

@assets
@vite('resources/js/passkeys.js')
@endassets

{{-- Hidden until passkeys are known to work, so it takes no space (or gap) otherwise --}}
<div
    class="hidden"
    x-bind:class="{ hidden: !supported }"
    x-data="{
        supported: false,
        loading: false,
        error: null,
        updateSupport() {
            this.supported = Boolean(window.Passkeys?.isSupported());
        },
        init() {
            this.updateSupport();

            window.addEventListener('passkeys:ready', () => this.updateSupport(), { once: true });
        },
        async verify() {
            this.loading = true;
            this.error = null;
            try {
                const response = await window.Passkeys.verify({
                    routes: {
                        options: '{{ route($optionsRoute) }}',
                        submit: '{{ route($submitRoute) }}',
                    },
                });
                Livewire.navigate(response.redirect || '/dashboard');
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
    }"
>
    <template x-if="supported">
        <div>
            <div class="grid gap-2">
                <x-button
                    variant="secondary"
                    class="w-full gap-3"
                    x-on:click="verify()"
                    x-bind:disabled="loading"
                >
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M7.86 2.95A9.74 9.74 0 0 1 21.75 12c0 1.37-.28 2.68-.79 3.86M12 21.75A9.75 9.75 0 0 1 3.05 8.14M12 6.75A5.25 5.25 0 0 1 17.25 12c0 2.4-.6 4.66-1.65 6.64M6.75 12a5.24 5.24 0 0 1 1.55-3.73M12 12c0 3.03-.87 5.85-2.37 8.24M12 9.75v2.25" />
                    </svg>
                    <span x-show="!loading">{{ $label }}</span>
                    <span x-show="loading" x-cloak>{{ $loadingLabel }}</span>
                </x-button>
                <p x-show="error" x-text="error" x-cloak class="text-center text-preset-5 text-red-600 dark:text-red-400"></p>
            </div>

            {{-- "Or continue with email" between two rules --}}
            <div class="mt-8 flex items-center gap-4 text-preset-5 font-normal text-dark-grey">
                <span class="h-px flex-1 bg-very-dark-blue/15 dark:bg-white/15"></span>
                {{ $separator }}
                <span class="h-px flex-1 bg-very-dark-blue/15 dark:bg-white/15"></span>
            </div>
        </div>
    </template>
</div>
