@props([
    'title' => 'Something went wrong',
    'message' => 'Please try again.',
])

<div {{ $attributes->class(['border border-danger/40 bg-danger-muted p-6']) }} role="alert">
    <p class="font-display text-sm uppercase tracking-widest text-ink">{{ $title }}</p>
    <p class="mt-2 text-sm text-ink-secondary">{{ $message }}</p>
</div>
