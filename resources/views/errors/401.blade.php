<x-error-page code="401" :title="__('Please log in')" :message="__('You need to be logged in to see this page.')">
    <x-button :href="route('login')">{{ __('Log in') }}</x-button>
    <x-button variant="secondary" :href="url('/')">{{ __('Back to all jobs') }}</x-button>
</x-error-page>
