@props([
    'type' => 'info',
    'title' => null,
    'message' => null,
])

@php
    $styles = match ($type) {
        'success' => [
            'iconColor' => 'var(--sa-grass)',
            'icon' => 'check',
        ],
        'warning' => [
            'iconColor' => 'var(--sa-gold)',
            'icon' => 'alert',
        ],
        'error' => [
            'iconColor' => 'var(--sa-alert-red)',
            'icon' => 'alert',
        ],
        default => [
            'iconColor' => 'var(--sa-text-heading)',
            'icon' => 'shield',
        ],
    };
@endphp

<div
    {{ $attributes->merge(['class' => 'sa-card flex items-start gap-3 px-4 py-3.5 text-sm']) }}
    style="color: var(--sa-text-primary);"
    role="status"
>
    <span class="mt-0.5 shrink-0" style="color: {{ $styles['iconColor'] }};">
        <x-icon :name="$styles['icon']" class="w-4 h-4" />
    </span>
    <div class="min-w-0 flex-1">
        @if($title)
            <p class="font-semibold" style="color: var(--sa-text-primary);">{{ $title }}</p>
        @endif
        @if($message)
            <p class="leading-relaxed" style="color: var(--sa-text-body);">{{ $message }}</p>
        @else
            {{ $slot }}
        @endif
    </div>
</div>
