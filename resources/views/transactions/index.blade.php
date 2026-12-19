@extends('layouts.app')

@section('page_title', 'Riwayat Transaksi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Catatan pergerakan barang masuk dan keluar bersifat permanen untuk menjaga keakuratan riwayat stok.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('transactions.in.create') }}" class="sa-btn-sand text-xs">
                <x-icon name="arrow-down-left" class="w-4 h-4" />
                <span>Barang Masuk</span>
            </a>
            <a href="{{ route('transactions.out.create') }}" class="sa-btn-primary text-xs">
                <x-icon name="arrow-up-right" class="w-4 h-4" />
                <span>Barang Keluar</span>
            </a>
        </div>
    </div>

    {{-- Summary pills --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sa-card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium" style="color: var(--sa-text-muted);">Total Akumulasi Barang Masuk</p>
                <p class="text-2xl font-semibold mt-1 sa-tabular" style="color: var(--sa-text-primary);">
                    {{ number_format($inTotal, 0, ',', '.') }} unit
                </p>
            </div>
            <span class="h-10 w-10 rounded-full flex items-center justify-center" style="background-color: var(--sa-badge-safe-bg); color: var(--sa-badge-safe-text);">
                <x-icon name="arrow-down-left" class="w-5 h-5" />
            </span>
        </div>

        <div class="sa-card p-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-medium" style="color: var(--sa-text-muted);">Total Akumulasi Barang Keluar</p>
                <p class="text-2xl font-semibold mt-1 sa-tabular" style="color: var(--sa-text-primary);">
                    {{ number_format($outTotal, 0, ',', '.') }} unit
                </p>
            </div>
            <span class="h-10 w-10 rounded-full flex items-center justify-center" style="background-color: var(--sa-badge-low-bg); color: var(--sa-badge-low-text);">
                <x-icon name="arrow-up-right" class="w-5 h-5" />
            </span>
        </div>
    </div>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="sa-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4 space-y-1.5">
                <label for="item_id" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Barang</label>
                <select id="item_id" name="item_id" class="sa-input">
                    <option value="">Semua barang</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}" @selected((string) $itemId === (string) $item->id)>
                            {{ $item->sku }} | {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1.5">
                <label for="type" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Jenis</label>
                <select id="type" name="type" class="sa-input">
                    <option value="">Semua jenis</option>
                    <option value="in" @selected($type === 'in')>Barang Masuk</option>
                    <option value="out" @selected($type === 'out')>Barang Keluar</option>
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1.5">
                <label for="date_from" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Dari Tanggal</label>
                <input id="date_from" name="date_from" type="date" value="{{ $dateFrom }}" class="sa-input">
            </div>

            <div class="lg:col-span-2 space-y-1.5">
                <label for="date_to" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Sampai Tanggal</label>
                <input id="date_to" name="date_to" type="date" value="{{ $dateTo }}" class="sa-input">
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="sa-btn-primary w-full justify-center py-2.5 text-xs">Filter</button>
                @if($itemId || $type || $dateFrom || $dateTo)
                    <a href="{{ route('transactions.index') }}" class="sa-btn-sand px-3 py-2.5 text-xs">Reset</a>
                @endif
            </div>
        </div>
    </form>

    @if($transactions->isEmpty())
        <div class="sa-card p-10 text-center space-y-2">
            <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Belum ada transaksi yang sesuai filter</h2>
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Coba ubah rentang tanggal atau pilih semua jenis transaksi.
            </p>
        </div>
    @else
        <x-table :headers="[
            ['label' => 'Waktu'],
            ['label' => 'Barang'],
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
                    <td class="px-5 py-3.5">
                        @if($trx->item && ! $trx->item->trashed())
                            <a href="{{ route('items.show', $trx->item_id) }}" class="font-semibold hover:underline" style="color: var(--sa-text-primary);">
                                {{ $trx->item->name }}
                            </a>
                        @else
                            <span class="font-medium" style="color: var(--sa-text-muted);">
                                {{ $trx->item?->name ?? 'Barang tidak tersedia' }} (Diarsipkan)
                            </span>
                        @endif
                        @if($trx->item)
                            <span class="block text-xs" style="color: var(--sa-text-muted);">{{ $trx->item->sku }}</span>
                        @endif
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
                        {{ $trx->type === 'in' ? '+' : '' }}{{ number_format($trx->quantity, 0, ',', '.') }} {{ $trx->item?->unit }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                        {{ number_format($trx->stock_before, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 font-medium whitespace-nowrap sa-tabular" style="color: var(--sa-text-primary);">
                        {{ number_format($trx->stock_after, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-3.5 text-xs max-w-xs" style="color: var(--sa-text-body);">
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
@endsection
