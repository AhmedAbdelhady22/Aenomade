@props([
    'state' => 'idle',
])

<div
    {{ $attributes->merge(['class' => 'studio-field pointer-events-none fixed inset-0 z-0 h-dvh overflow-hidden']) }}
    data-studio-field
    data-state="{{ $state }}"
    data-intended-state="{{ $state }}"
    aria-hidden="true"
>
    <div data-studio-field-fallback class="studio-field-fallback absolute inset-0 transition-opacity duration-ui">
        <span class="studio-blob studio-blob--a"></span>
        <span class="studio-blob studio-blob--b"></span>
        <span class="studio-blob studio-blob--c"></span>
    </div>
    <canvas data-studio-field-canvas class="absolute inset-0 h-full w-full" hidden></canvas>
    <div class="studio-grain absolute inset-0"></div>
</div>
