{{--
    Heading for the account pages: a 28px title and a line of grey text below it.

    Usage:
        <x-auth-header title="Welcome back" description="Log in to post and manage your jobs." />
--}}
@props([
    'title',
    'description' => null,
])

<div class="flex flex-col gap-3">
    <h1 class="text-preset-1 text-very-dark-blue dark:text-white">{{ $title }}</h1>
    @if ($description)
        <p class="text-preset-4 text-dark-grey">{{ $description }}</p>
    @endif
</div>
