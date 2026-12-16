{{--
    Layout for every email: the violet devjobs band, a white card with the message, and
    a footer saying why the email was sent. Colors and type are in themes/devjobs.css
    (config/mail.php sets the theme). Plain-text emails use Laravel's own template.
--}}
<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')" />
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
{{ __('You’re getting this email because of your account on :app.', ['app' => config('app.name')]) }}<br>
© {{ date('Y') }} {{ config('app.name') }}
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
