@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'helper' => null,
    'disabled' => false,
    'readonly' => false,
])

@php
    $inputId = $attributes->get('id', $name);
    $resolvedValue = old($name, $value);
@endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-medium" style="color: var(--sa-text-heading);">
            {{ $label }}
            @if($required)
                <span style="color: var(--sa-ember-orange);">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $resolvedValue }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($disabled) disabled @endif
        @if($readonly) readonly @endif
        {{ $attributes->except(['id'])->merge(['class' => 'sa-input']) }}
    >

    @if($helper)
        <p class="text-xs" style="color: var(--sa-text-muted);">{{ $helper }}</p>
    @endif

    @error($name)
        <p class="text-xs font-medium" style="color: var(--sa-badge-empty-text);">{{ $message }}</p>
    @enderror
</div>
