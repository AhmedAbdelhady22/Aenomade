@php
    $events = collect(session('analytics_events', []))
        ->when($seo->analyticsEvent, fn ($collection) => $collection->push([
            'event' => $seo->analyticsEvent,
            'label' => $seo->analyticsLabel,
        ]))
        ->filter(fn ($item) => filled($item['event'] ?? null))
        ->values()
        ->all();
@endphp

@if ($events !== [])
    <script>
        window.__agencyPendingAnalytics = @json($events);
    </script>
@endif

@php session()->forget('analytics_events'); @endphp
