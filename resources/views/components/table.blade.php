@props([
    'headers' => [],
])

<div {{ $attributes->merge(['class' => 'sa-card overflow-hidden']) }}>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            @if(! empty($headers))
                <thead>
                    <tr style="background-color: var(--sa-bg-stone);">
                        @foreach($headers as $header)
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide whitespace-nowrap {{ $header['class'] ?? '' }}" style="color: var(--sa-text-muted);">
                                {{ $header['label'] ?? $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="text-sm">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
