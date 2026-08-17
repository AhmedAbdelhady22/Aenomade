@props([
    'open' => false,
    'title' => 'Dialog',
])

<div
    x-data="{ open: @js($open) }"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 p-4"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $title }}"
>
    <div class="w-full max-w-lg border border-line bg-elevated p-6">
        {{ $slot }}
        <button type="button" class="mt-6 text-sm text-ink-secondary" @click="open = false">Close</button>
    </div>
</div>
