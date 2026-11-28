@props([
    'seo',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $seo->title }}</title>
        <meta name="description" content="{{ $seo->description }}">

        <x-seo.meta :seo="$seo" />

        @include('components.analytics.config')

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
        <style>
            html.intro-busy { overflow: hidden; }
            html.intro-done [data-intro] { display: none !important; }
            [data-intro] { position: fixed; inset: 0; z-index: 60; background: #f2ebe1; }
            @media (prefers-reduced-motion: reduce) {
                html.intro-busy { overflow: auto; }
                [data-intro] { display: none !important; }
            }
        </style>
        <script>
            (function () {
                try {
                    if (sessionStorage.getItem('agency-intro') === '1') {
                        document.documentElement.classList.add('intro-done');
                        return;
                    }
                } catch (error) {}
                document.documentElement.classList.add('intro-busy');
            })();
        </script>
        <noscript>
            <style>
                [data-intro] { display: none !important; }
                html.intro-busy { overflow: auto; }
            </style>
        </noscript>
    </head>
    <body class="relative min-h-screen font-sans text-ink antialiased">
        <x-intro-screen />
        <x-studio-field />

        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[70] focus:bg-accent focus:px-4 focus:py-2 focus:text-background">
            Skip to content
        </a>

        <div class="relative z-10">
            <x-cursor />
            <x-navigation />

            <main id="main-content">
                {{ $slot }}
            </main>

            <x-footer />
        </div>

        @include('components.analytics.events')

        @livewireScripts
    </body>
</html>
