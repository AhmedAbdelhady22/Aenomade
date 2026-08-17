@props([
    'message' => null,
])

<div {{ $attributes->merge(['class' => 'border border-line bg-elevated px-4 py-3 text-sm text-ink']) }} role="status" aria-live="polite">
    {{ $message ?? $slot }}
</div>
