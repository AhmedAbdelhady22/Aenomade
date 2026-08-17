@props([
    'label',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'error' => null,
])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="mb-2 block font-display text-xs uppercase tracking-widest text-ink-secondary">
        {{ $label }}
        @if ($required)
            <span class="text-accent">*</span>
        @endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $value }}"
        @required($required)
        {{ $attributes->except('class')->merge(['class' => 'w-full border border-line bg-elevated px-4 py-3 text-ink placeholder:text-ink-muted focus:border-accent']) }}
    >
    @if ($error)
        <p class="mt-2 text-sm text-red-400" role="alert">{{ $error }}</p>
    @endif
</div>
