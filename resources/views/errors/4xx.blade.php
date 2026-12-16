{{-- Any other 4xx error without its own view. --}}
<x-error-page :code="$exception->getStatusCode()" :title="__('This page isn’t available')" :message="__('Check the link, or head back to the job board.')" />
