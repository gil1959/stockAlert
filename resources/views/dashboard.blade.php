@extends('layouts.app')

@section('page_title', 'Dashboard Inventaris')

@section('content')
    {{-- Top summary row --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="sa-card p-5 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Total Jenis Barang</span>
                <span class="h-8 w-8 rounded-full flex items-center justify-center" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary);">
                    <x-icon name="box" class="w-4 h-4" />
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($totalItems, 0, ',', '.') }}
            </p>
            <a href="{{ route('items.index') }}" class="inline-block text-xs sa-inline-link">Lihat seluruh barang</a>
        </div>

        <div class="sa-card p-5 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Barang Perlu Restock</span>
                <span class="h-8 w-8 rounded-full flex items-center justify-center" style="background-color: var(--sa-badge-low-bg); color: var(--sa-badge-low-text);">
                    <x-icon name="alert" class="w-4 h-4" />
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight sa-tabular" style="color: {{ $lowStockCount > 0 ? 'var(--sa-alert-red)' : 'var(--sa-text-primary)' }};">
                {{ number_format($lowStockCount, 0, ',', '.') }}
            </p>
            <a href="{{ route('items.low-stock') }}" class="inline-block text-xs sa-inline-link">Buka daftar stok menipis</a>
        </div>

        <div class="sa-card p-5 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Total Unit Tersedia</span>
                <span class="h-8 w-8 rounded-full flex items-center justify-center" style="background-color: var(--sa-badge-safe-bg); color: var(--sa-badge-safe-text);">
                    <x-icon name="check" class="w-4 h-4" />
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($totalStockUnits, 0, ',', '.') }}
            </p>
            <p class="text-xs" style="color: var(--sa-text-muted);">Akumulasi seluruh stok aktif</p>
        </div>

        <div class="sa-card p-5 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium" style="color: var(--sa-text-muted);">Transaksi Hari Ini</span>
                <span class="h-8 w-8 rounded-full flex items-center justify-center" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary);">
                    <x-icon name="history" class="w-4 h-4" />
                </span>
            </div>
            <p class="text-3xl font-semibold tracking-tight sa-tabular" style="color: var(--sa-text-primary);">
                {{ number_format($todayTransactions, 0, ',', '.') }}
            </p>
            <p class="text-xs sa-tabular" style="color: var(--sa-text-muted);">
                Masuk {{ number_format($todayInQty, 0, ',', '.') }} / Keluar {{ number_format($todayOutQty, 0, ',', '.') }}
            </p>
        </div>
    </section>

    {{-- Asymmetric workspace row: dark quick-action card + low-stock warning list --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left dark focal action card (inspired by DESIGN.md Dark Feature Card) --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="rounded-[18px] p-5 space-y-4 bg-[#121212] text-[#fbfaf9]" style="box-shadow: 0 0 24px 0 rgba(0, 0, 0, 0.14);">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-semibold tracking-tight text-[#fbfaf9]">Aksi Cepat Gudang</h2>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium bg-white/10 text-[#fbfaf9]">
                        {{ auth()->user()->isOwner() ? 'Pemilik' : 'Staf' }}
                    </span>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('transactions.in.create') }}" class="flex items-center gap-3 rounded-[12px] p-2.5 bg-white/5 hover:bg-white/10 transition">
                        <span class="h-10 w-10 rounded-full flex items-center justify-center shrink-0 bg-[#00ca48] text-[#121212]">
                            <x-icon name="arrow-down-left" class="w-5 h-5" />
                        </span>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-[#fbfaf9]">Catat Barang Masuk</span>
                            <span class="block text-xs text-white/65">Tambah stok dari pembelian atau produksi</span>
                        </div>
                    </a>

                    <a href="{{ route('transactions.out.create') }}" class="flex items-center gap-3 rounded-[12px] p-2.5 bg-white/5 hover:bg-white/10 transition">
                        <span class="h-10 w-10 rounded-full flex items-center justify-center shrink-0 bg-[#ff58ae] text-[#121212]">
                            <x-icon name="arrow-up-right" class="w-5 h-5" />
                        </span>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-[#fbfaf9]">Catat Barang Keluar</span>
                            <span class="block text-xs text-white/65">Kurangi stok penjualan atau pemakaian</span>
                        </div>
                    </a>

                    @if(auth()->user()->isOwner())
                        <a href="{{ route('items.create') }}" class="flex items-center gap-3 rounded-[12px] p-2.5 bg-white/5 hover:bg-white/10 transition">
                            <span class="h-10 w-10 rounded-full flex items-center justify-center shrink-0 bg-[#64c6ff] text-[#121212]">
                                <x-icon name="plus" class="w-5 h-5" />
                            </span>
                            <div class="min-w-0">
                                <span class="block text-sm font-semibold text-[#fbfaf9]">Tambah Barang Baru</span>
                                <span class="block text-xs text-white/65">Daftarkan SKU dan batas minimum</span>
                            </div>
                        </a>
                    @endif

                    <a href="{{ route('transactions.index') }}" class="flex items-center gap-3 rounded-[12px] p-2.5 bg-white/5 hover:bg-white/10 transition">
                        <span class="h-10 w-10 rounded-full flex items-center justify-center shrink-0 bg-[#9f4fff] text-[#fbfaf9]">
                            <x-icon name="history" class="w-5 h-5" />
                        </span>
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-[#fbfaf9]">Riwayat Transaksi</span>
                            <span class="block text-xs text-white/65">Pantau catatan masuk dan keluar</span>
                        </div>
                    </a>
                </div>
            </div>

            {{-- Store visual summary card --}}
            <div class="sa-card overflow-hidden">
                <div class="h-32 w-full overflow-hidden">
                    <img
                        src="{{ asset('images/store-shelves.jpg') }}"
                        alt="Rak etalase barang UMKM tertata rapi"
                        class="w-full h-full object-cover"
                    >
                </div>
                <div class="p-4 space-y-1">
                    <h3 class="text-sm font-semibold" style="color: var(--sa-text-primary);">Stok Selalu Tersinkron</h3>
                    <p class="text-xs leading-relaxed" style="color: var(--sa-text-muted);">
                        Jumlah persediaan hanya berubah melalui transaksi agar audit stok tetap akurat.
                    </p>
                </div>
            </div>
        </div>

        {{-- Right column: Low-stock alerts + recent transactions --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Low stock alert panel --}}
            <div class="sa-card p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight" style="color: var(--sa-text-primary);">Peringatan Stok Minimum</h2>
                        <p class="text-xs mt-0.5" style="color: var(--sa-text-muted);">
                            Barang dengan stok saat ini kurang dari atau sama dengan batas minimum
                        </p>
                    </div>
                    <a href="{{ route('items.low-stock') }}" class="text-xs sa-inline-link">Lihat semua ({{ $lowStockCount }})</a>
                </div>

                @if($lowStockItems->isEmpty())
                    <div class="sa-stone-panel p-6 text-center space-y-2">
                        <p class="text-sm font-medium" style="color: var(--sa-text-heading);">Semua stok barang berada di atas batas minimum</p>
                        <p class="text-xs" style="color: var(--sa-text-muted);">Belum ada barang yang memerlukan pengisian ulang saat ini.</p>
                    </div>
                @else
                    <div class="divide-y" style="border-color: var(--sa-border-hairline);">
                        @foreach($lowStockItems as $item)
                            <div class="py-3 first:pt-0 last:pb-0 flex flex-wrap items-center justify-between gap-3">
                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <a href="{{ route('items.show', $item) }}" class="text-sm font-semibold hover:underline" style="color: var(--sa-text-primary);">
                                            {{ $item->name }}
                                        </a>
                                        <span class="text-xs px-2 py-0.5 rounded-[6px] sa-tabular" style="background-color: var(--sa-bg-stone); color: var(--sa-text-muted);">
                                            {{ $item->sku }}
                                        </span>
                                    </div>
                                    <p class="text-xs sa-tabular" style="color: var(--sa-text-muted);">
                                        Tersisa <strong style="color: var(--sa-text-primary);">{{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit }}</strong>
                                        dari batas min {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}
                                        @if($item->category)
                                            ({{ $item->category->name }})
                                        @endif
                                    </p>
                                </div>

                                <div class="flex items-center gap-2.5 shrink-0">
                                    <x-stock-badge :item="$item" />
                                    <a href="{{ route('transactions.in.create', ['item_id' => $item->id]) }}" class="sa-btn-sand text-xs px-3 py-1.5">
                                        Restock
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Recent transactions --}}
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold tracking-tight" style="color: var(--sa-text-primary);">Transaksi Terbaru</h2>
                    <a href="{{ route('transactions.index') }}" class="text-xs sa-inline-link">Buka riwayat lengkap</a>
                </div>

                @if($recentTransactions->isEmpty())
                    <div class="sa-card p-6 text-center space-y-2">
                        <p class="text-sm font-medium" style="color: var(--sa-text-heading);">Belum ada transaksi tercatat</p>
                        <p class="text-xs" style="color: var(--sa-text-muted);">Mulai catat barang masuk atau barang keluar untuk memantau pergerakan stok.</p>
                    </div>
                @else
                    <x-table :headers="[
                        ['label' => 'Waktu'],
                        ['label' => 'Barang'],
                        ['label' => 'Jenis'],
                        ['label' => 'Jumlah'],
                        ['label' => 'Stok Akhir'],
                        ['label' => 'Petugas'],
                    ]">
                        @foreach($recentTransactions as $trx)
                            <tr class="sa-table-row">
                                <td class="px-5 py-3.5 text-xs whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                                    {{ $trx->transacted_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('items.show', $trx->item_id) }}" class="font-medium hover:underline" style="color: var(--sa-text-primary);">
                                        {{ $trx->item?->name ?? 'Barang terhapus' }}
                                    </a>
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
                                <td class="px-5 py-3.5 whitespace-nowrap sa-tabular" style="color: var(--sa-text-body);">
                                    {{ number_format($trx->stock_after, 0, ',', '.') }} {{ $trx->item?->unit }}
                                </td>
                                <td class="px-5 py-3.5 text-xs whitespace-nowrap" style="color: var(--sa-text-muted);">
                                    {{ $trx->user?->name ?? 'Pengguna' }}
                                </td>
                            </tr>
                        @endforeach
                    </x-table>
                @endif
            </div>
        </div>
    </section>
@endsection
