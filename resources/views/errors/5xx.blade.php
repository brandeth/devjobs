{{-- Any other 5xx error without its own view. --}}
<x-error-page :code="$exception->getStatusCode()" :title="__('Something went wrong')" :message="__('We hit a problem on our side. Please try again in a few minutes.')" />
