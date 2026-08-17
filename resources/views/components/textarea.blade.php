@props([
    'label',
    'name',
    'required' => false,
    'error' => null,
])

<div>
    <label for="{{ $name }}" class="mb-2 block font-display text-xs uppercase tracking-widest text-ink-secondary">
        {{ $label }}
        @if ($required)
            <span class="text-accent">*</span>
        @endif
    </label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        @required($required)
        {{ $attributes->merge(['class' => 'w-full border border-line bg-elevated px-4 py-3 text-ink placeholder:text-ink-muted focus:border-accent']) }}
    >{{ $slot }}</textarea>
    @if ($error)
        <p class="mt-2 text-sm text-red-400" role="alert">{{ $error }}</p>
    @endif
</div>
