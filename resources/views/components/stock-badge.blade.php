@props(['item'])

@php
    $status = $item->stockStatus();
    $config = match ($status) {
        'empty' => [
            'label' => 'Habis',
            'icon' => 'close',
            'iconColor' => 'var(--sa-alert-red)',
        ],
        'low' => [
            'label' => 'Stok Menipis',
            'icon' => 'alert',
            'iconColor' => 'var(--sa-gold)',
        ],
        default => [
            'label' => 'Stok Aman',
            'icon' => 'check',
            'iconColor' => 'var(--sa-grass)',
        ],
    };
@endphp

<span
    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium whitespace-nowrap"
    style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);"
>
    <span style="color: {{ $config['iconColor'] }};">
        <x-icon :name="$config['icon']" class="w-3.5 h-3.5" />
    </span>
    <span>{{ $config['label'] }}</span>
</span>
