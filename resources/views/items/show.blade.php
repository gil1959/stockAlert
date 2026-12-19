@extends('layouts.app')

@section('page_title', $item->name)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2.5 flex-wrap">
            <span class="rounded-[6px] px-2.5 py-1 text-xs font-semibold sa-tabular" style="background-color: var(--sa-bg-stone); color: var(--sa-text-heading);">
                {{ $item->sku }}
            </span>
            <x-stock-badge :item="$item" />
            <span class="text-xs" style="color: var(--sa-text-muted);">
                Kategori: {{ $item->category?->name ?? 'Tanpa kategori' }}
            </span>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('transactions.in.create', ['item_id' => $item->id]) }}" class="sa-btn-sand text-xs">
                <x-icon name="arrow-down-left" class="w-3.5 h-3.5" />
                <span>Barang Masuk</span>
            </a>
            <a href="{{ route('transactions.out.create', ['item_id' => $item->id]) }}" class="sa-btn-primary text-xs">
                <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                <span>Barang Keluar</span>
            </a>
            @if(auth()->user()->isOwner())
                <a href="{{ route('items.edit', $item) }}" class="sa-btn-sand text-xs">
                    <x-icon name="edit" class="w-3.5 h-3.5" />
                    <span>Ubah</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Item summary cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sa-card p-5 space-y-1.5">
            <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Stok Tersedia</span>
            <p class="text-2xl font-semibold sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit }}
            </p>
        </div>

        <div class="sa-card p-5 space-y-1.5">
            <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Batas Minimum</span>
            <p class="text-2xl font-semibold sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}
            </p>
        </div>

        <div class="sa-card p-5 space-y-1.5">
            <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Total Riwayat Transaksi</span>
            <p class="text-2xl font-semibold sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($transactions->total(), 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Item transaction history --}}
    <div class="space-y-3">
        <h2 class="text-lg font-semibold tracking-tight" style="color: var(--sa-text-primary);">Riwayat Pergerakan Stok</h2>

        @if($transactions->isEmpty())
            <div class="sa-card p-8 text-center space-y-2">
                <p class="text-sm font-medium" style="color: var(--sa-text-heading);">Belum ada riwayat transaksi untuk barang ini</p>
                <p class="text-xs" style="color: var(--sa-text-muted);">Gunakan tombol Barang Masuk atau Barang Keluar untuk mencatat transaksi.</p>
            </div>
        @else
            <x-table :headers="[
                ['label' => 'Waktu Transaksi'],
                ['label' => 'Jenis'],
                ['label' => 'Jumlah'],
                ['label' => 'Stok Sebelum'],
                ['label' => 'Stok Sesudah'],
                ['label' => 'Catatan'],
                ['label' => 'Petugas'],
            ]">
                @foreach($transactions as $trx)
                    <tr class="sa-table-row">
                        <td class="px-5 py-3.5 text-xs whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                            {{ $trx->transacted_at->translatedFormat('d M Y, H:i') }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if($trx->type === 'in')
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);">
                                    <span style="color: var(--sa-grass);"><x-icon name="arrow-down-left" class="w-3.5 h-3.5" /></span>
                                    <span>Masuk</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);">
                                    <span style="color: var(--sa-gold);"><x-icon name="arrow-up-right" class="w-3.5 h-3.5" /></span>
                                    <span>Keluar</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-semibold whitespace-nowrap sa-tabular" style="color: var(--sa-text-primary);">
                            {{ $trx->type === 'in' ? '+' : '' }}{{ number_format($trx->quantity, 0, ',', '.') }} {{ $item->unit }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                            {{ number_format($trx->stock_before, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 font-medium whitespace-nowrap sa-tabular" style="color: var(--sa-text-primary);">
                            {{ number_format($trx->stock_after, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-xs" style="color: var(--sa-text-body);">
                            {{ $trx->note ?? 'Tanpa catatan' }}
                        </td>
                        <td class="px-5 py-3.5 text-xs whitespace-nowrap" style="color: var(--sa-text-muted);">
                            {{ $trx->user?->name ?? 'Pengguna' }}
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <x-pagination :paginator="$transactions" />
        @endif
    </div>
@endsection
