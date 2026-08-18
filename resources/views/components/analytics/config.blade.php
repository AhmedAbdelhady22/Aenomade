@php
    $ga4 = config('analytics.ga4_measurement_id');
    $metaPixel = config('analytics.meta_pixel_id');
    $analyticsConfig = [
        'ga4' => $ga4,
        'metaPixel' => $metaPixel,
        'events' => config('analytics.events'),
    ];
@endphp

@if ($ga4 || $metaPixel)
    <script>
        window.__agencyAnalytics = @json($analyticsConfig);
    </script>
@endif
