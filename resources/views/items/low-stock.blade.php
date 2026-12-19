@extends('layouts.app')

@section('page_title', 'Barang Stok Menipis')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Menampilkan seluruh barang dengan jumlah stok saat ini kurang dari atau sama dengan batas minimum ({{ $lowStockCount }} barang).
            </p>
        </div>
        <a href="{{ route('transactions.in.create') }}" class="sa-btn-primary text-xs">
            <x-icon name="arrow-down-left" class="w-4 h-4" />
            <span>Catat Barang Masuk</span>
        </a>
    </div>

    @if($items->isEmpty())
        <div class="sa-card p-10 text-center space-y-3">
            <div class="h-11 w-11 rounded-full mx-auto flex items-center justify-center" style="background-color: var(--sa-badge-safe-bg); color: var(--sa-badge-safe-text);">
                <x-icon name="check" class="w-5 h-5" />
            </div>
            <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Tidak ada stok yang menipis</h2>
            <p class="text-sm max-w-md mx-auto" style="color: var(--sa-text-muted);">
                Seluruh barang aktif saat ini memiliki jumlah persediaan di atas batas minimum.
            </p>
            <div class="pt-2">
                <a href="{{ route('items.index') }}" class="sa-btn-sand text-xs">Kembali ke Data Barang</a>
            </div>
        </div>
    @else
        <x-table :headers="[
            ['label' => 'SKU'],
            ['label' => 'Nama Barang'],
            ['label' => 'Kategori'],
            ['label' => 'Stok Tersedia'],
            ['label' => 'Batas Minimum'],
            ['label' => 'Status'],
            ['label' => 'Tindakan', 'class' => 'text-right'],
        ]">
            @foreach($items as $item)
                <tr class="sa-table-row">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="rounded-[6px] px-2 py-1 text-xs font-medium sa-tabular" style="background-color: var(--sa-bg-stone); color: var(--sa-text-heading);">
                            {{ $item->sku }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="{{ route('items.show', $item) }}" class="font-semibold hover:underline" style="color: var(--sa-text-primary);">
                            {{ $item->name }}
                        </a>
                    </td>
                    <td class="px-5 py-3.5 text-xs whitespace-nowrap" style="color: var(--sa-text-body);">
                        {{ $item->category?->name ?? 'Tanpa kategori' }}
                    </td>
                    <td class="px-5 py-3.5 font-semibold whitespace-nowrap sa-tabular" style="color: var(--sa-alert-red);">
                        {{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                        {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <x-stock-badge :item="$item" />
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                        <a href="{{ route('transactions.in.create', ['item_id' => $item->id]) }}" class="sa-btn-primary text-xs px-3.5 py-1.5">
                            <x-icon name="plus" class="w-3.5 h-3.5" />
                            <span>Restock</span>
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$items" />
    @endif
@endsection
