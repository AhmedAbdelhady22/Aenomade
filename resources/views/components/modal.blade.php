@props([
    'open' => false,
    'title' => 'Dialog',
])

<div
    x-data="{
        open: @js($open),
        close() {
            this.open = false
        },
    }"
    x-show="open"
    x-cloak
    @keydown.escape.window="close()"
    class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modal-title"
>
    <button type="button" class="absolute inset-0 cursor-default" aria-label="Close dialog" @click="close()"></button>
    <div class="relative w-full max-w-lg border border-line bg-elevated p-6" @click.stop>
        <h2 id="modal-title" class="font-display text-xl text-ink">{{ $title }}</h2>
        <div class="mt-4 text-sm leading-relaxed text-ink-secondary">
            {{ $slot }}
        </div>
        <x-button type="button" variant="secondary" class="mt-6" @click="close()">Close</x-button>
    </div>
</div>
