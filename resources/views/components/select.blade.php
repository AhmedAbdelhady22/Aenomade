@props([
    'label',
    'name',
    'required' => false,
    'error' => null,
    'disabled' => false,
    'hint' => null,
])

@php
    $errorId = $name.'-error';
    $hintId = $name.'-hint';
    $describedBy = collect([$hint ? $hintId : null, $error ? $errorId : null])->filter()->implode(' ');
@endphp

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="type-overline mb-2 block text-ink-secondary">
        {{ $label }}
        @if ($required)
            <span class="text-accent">*</span>
        @endif
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        @disabled($disabled)
        @if ($error) aria-invalid="true" @endif
        @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->except('class')->merge(['class' => 'control']) }}
    >
        {{ $slot }}
    </select>
    @if ($hint)
        <p id="{{ $hintId }}" class="mt-2 text-sm text-ink-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p id="{{ $errorId }}" class="mt-2 text-sm text-danger" role="alert">{{ $error }}</p>
    @endif
</div>
