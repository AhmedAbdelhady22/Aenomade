@props([
    'value' => 0,
    'max' => 100,
    'label' => 'Progress',
])

<div {{ $attributes }}>
    <div class="mb-2 flex items-center justify-between type-overline text-ink-secondary">
        <span>{{ $label }}</span>
        <span>{{ $value }}/{{ $max }}</span>
    </div>
    <div class="h-1 bg-elevated" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-label="{{ $label }}">
        <div class="h-full bg-accent transition-[width] duration-ui ease-ui" style="width: {{ min(100, max(0, ($value / max(1, $max)) * 100)) }}%"></div>
    </div>
</div>
