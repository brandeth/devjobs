{{--
    <head> contents for every page.

    Pass `title` for the page's name: the tab reads "{title} | devjobs", or
    "devjobs | Find developer jobs" without one (the home page). `description` is the
    snippet search engines show; it defaults to a line about devjobs.
--}}
@php
    $appName = config('app.name', 'devjobs');
    $pageTitle = filled($title ?? null) ? $title.' | '.$appName : $appName.' | '.__('Find developer jobs');
    $pageDescription = filled($description ?? null) ? $description : __('Find your next developer job, or post jobs for your company, on :app.', ['app' => $appName]);
@endphp

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}" />

{{-- Icons: violet "d" tile. The SVG is for modern browsers, the .ico for older ones. --}}
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<meta name="theme-color" content="#5964E0" />

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
