@props([
    'title' => null,
    'metaDescription' => null,
    'robots' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? $brand->name() }}</title>
        <meta name="description" content="{{ $metaDescription ?? $brand->tagline() }}">
        @if ($robots)
            <meta name="robots" content="{{ $robots }}">
        @endif

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-background font-sans text-ink antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-accent focus:px-4 focus:py-2 focus:text-background">
            Skip to content
        </a>

        <x-cursor />
        <x-navigation />

        <main id="main-content">
            {{ $slot }}
        </main>

        <x-footer />

        @livewireScripts
    </body>
</html>
