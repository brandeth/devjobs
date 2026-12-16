{{--
    "Try the demo" on the account pages (not in the designs), below their form:
    a short line and a secondary button that starts a demo account (DemoController).
    Renders nothing when demo mode is off (config/demo.php).
--}}
@if (config('demo.enabled'))
    <div class="flex flex-col gap-4 border-t border-very-dark-blue/10 pt-8 dark:border-white/10" data-test="demo-invite">
        <p class="text-center text-preset-4 text-dark-grey">
            {{ __('Just looking around? Try the employer dashboard with a demo account. No sign-up needed.') }}
        </p>
        <form method="POST" action="{{ route('demo.store') }}">
            @csrf
            <x-button type="submit" variant="secondary" class="w-full" data-test="demo-button">{{ __('Try the demo') }}</x-button>
        </form>
    </div>
@endif
