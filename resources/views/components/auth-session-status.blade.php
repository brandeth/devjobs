{{--
    A status message from the session on the account pages, such as
    "A reset link will be sent…". Renders nothing without a status.

    Usage:
        <x-auth-session-status :status="session('status')" />
--}}
@props([
    'status',
])

@if ($status)
    <div role="status" {{ $attributes->class('rounded-md bg-violet/10 px-4 py-3 text-preset-4 text-violet dark:bg-violet/20 dark:text-light-violet') }}>
        {{ $status }}
    </div>
@endif
