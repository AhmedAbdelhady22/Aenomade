@props([
    'name',
    'value' => '1',
    'label',
    'checked' => false,
])

<label {{ $attributes->only('class')->merge(['class' => 'index-row control-check']) }}>
    <span class="font-display text-sm uppercase tracking-widest">{{ $label }}</span>
    <input
        type="checkbox"
        name="{{ $name }}"
        value="{{ $value }}"
        class="control-check__input"
        @checked($checked)
        {{ $attributes->except('class') }}
    >
</label>
