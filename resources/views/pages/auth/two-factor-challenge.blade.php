{{-- Two-factor challenge (not in the designs): the devjobs account layout, see layouts/auth/simple. --}}
<x-layouts::auth :title="__('Two-factor authentication')">
    <div class="flex flex-col gap-8">
        <div
            class="relative flex h-auto w-full flex-col gap-8"
            x-cloak
            x-data="{
                showRecoveryInput: @js($errors->has('recovery_code')),
                code: '',
                recovery_code: '',
                focusOtp() {
                    this.$nextTick(() => this.$refs.otp?.querySelector('input')?.focus());
                },
                init() {
                    if (! this.showRecoveryInput) {
                        this.focusOtp();
                    }
                },
                toggleInput() {
                    this.showRecoveryInput = !this.showRecoveryInput;

                    this.code = '';
                    this.recovery_code = '';

                    $nextTick(() => {
                        this.showRecoveryInput
                            ? this.$refs.recovery_code?.focus()
                            : this.focusOtp();
                    });
                },
            }"
        >
            <div x-show="!showRecoveryInput">
                <x-auth-header
                    :title="__('Authentication code')"
                    :description="__('Enter the authentication code provided by your authenticator application.')"
                />
            </div>

            <div x-show="showRecoveryInput">
                <x-auth-header
                    :title="__('Recovery code')"
                    :description="__('Please confirm access to your account by entering one of your emergency recovery codes.')"
                />
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}">
                @csrf

                <div class="flex flex-col gap-6">
                    <div x-show="!showRecoveryInput">
                        <div class="flex items-center justify-center" x-ref="otp">
                            <flux:otp
                                x-model="code"
                                length="6"
                                name="code"
                                label="OTP Code"
                                label:sr-only
                                class="mx-auto"
                             />
                        </div>
                    </div>

                    <div x-show="showRecoveryInput">
                        <x-form-field
                            name="recovery_code"
                            :label="__('Recovery code')"
                            x-ref="recovery_code"
                            x-bind:required="showRecoveryInput"
                            autocomplete="one-time-code"
                            x-model="recovery_code"
                        />
                    </div>

                    <x-button type="submit" class="w-full">{{ __('Continue') }}</x-button>
                </div>

                <p class="mt-8 text-center text-preset-4 text-dark-grey">
                    {{ __('Or') }}
                    <button type="button" x-on:click="toggleInput()" class="cursor-pointer rounded-sm font-bold text-violet transition-colors hover:text-light-violet focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet dark:text-light-violet dark:hover:text-white">
                        <span x-show="!showRecoveryInput">{{ __('use a recovery code') }}</span>
                        <span x-show="showRecoveryInput">{{ __('use an authentication code') }}</span>
                    </button>
                </p>
            </form>
        </div>
    </div>
</x-layouts::auth>
