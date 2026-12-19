@extends('layouts.app')

@section('page_title', 'Data Barang')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Kelola daftar persediaan, pantau batas minimum, dan lihat riwayat per barang.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('items.low-stock') }}" class="sa-btn-sand text-xs">
                <x-icon name="alert" class="w-4 h-4" />
                <span>Stok Menipis ({{ $lowStockCount }})</span>
            </a>

            @if(auth()->user()->isOwner())
                <a href="{{ route('items.create') }}" class="sa-btn-primary text-xs">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Tambah Barang</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Filter bar --}}
    <form method="GET" action="{{ route('items.index') }}" class="sa-card p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-5 space-y-1.5">
                <label for="search" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Cari Nama atau SKU</label>
                <div class="relative">
                    <input
                        id="search"
                        name="search"
                        type="text"
                        value="{{ $search }}"
                        placeholder="Ketik nama barang atau kode SKU"
                        class="sa-input pl-9"
                    >
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" style="color: var(--sa-text-muted);">
                        <x-icon name="search" class="w-4 h-4" />
                    </span>
                </div>
            </div>

            <div class="lg:col-span-3 space-y-1.5">
                <label for="category_id" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Kategori</label>
                <select id="category_id" name="category_id" class="sa-input">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 space-y-1.5">
                <label for="status" class="block text-xs font-medium" style="color: var(--sa-text-muted);">Status Stok</label>
                <select id="status" name="status" class="sa-input">
                    <option value="">Semua status</option>
                    <option value="safe" @selected($status === 'safe')>Stok Aman</option>
                    <option value="low" @selected($status === 'low')>Stok Menipis</option>
                    <option value="empty" @selected($status === 'empty')>Habis</option>
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="sa-btn-primary w-full justify-center py-2.5 text-xs">Terapkan</button>
                @if($search !== '' || $categoryId || $status)
                    <a href="{{ route('items.index') }}" class="sa-btn-sand px-3 py-2.5 text-xs">Reset</a>
                @endif
            </div>
        </div>
    </form>

    @if($items->isEmpty())
        <div class="sa-card p-10 text-center space-y-3">
            <div class="h-11 w-11 rounded-full mx-auto flex items-center justify-center" style="background-color: var(--sa-bg-stone); color: var(--sa-text-muted);">
                <x-icon name="box" class="w-5 h-5" />
            </div>
            <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Belum ada data barang yang sesuai</h2>
            <p class="text-sm max-w-md mx-auto" style="color: var(--sa-text-muted);">
                Ubah kata kunci pencarian atau tambahkan barang baru untuk mulai mencatat persediaan.
            </p>
            @if(auth()->user()->isOwner())
                <div class="pt-2">
                    <a href="{{ route('items.create') }}" class="sa-btn-primary text-xs">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Tambah Barang Pertama</span>
                    </a>
                </div>
            @endif
        </div>
    @else
        <x-table :headers="[
            ['label' => 'SKU'],
            ['label' => 'Nama Barang'],
            ['label' => 'Kategori'],
            ['label' => 'Stok Saat Ini'],
            ['label' => 'Batas Minimum'],
            ['label' => 'Status'],
            ['label' => 'Aksi', 'class' => 'text-right'],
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
                        <span class="block text-xs" style="color: var(--sa-text-muted);">Satuan {{ $item->unit }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-xs whitespace-nowrap" style="color: var(--sa-text-body);">
                        {{ $item->category?->name ?? 'Tanpa kategori' }}
                    </td>
                    <td class="px-5 py-3.5 font-semibold whitespace-nowrap sa-tabular" style="color: var(--sa-text-primary);">
                        {{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap sa-tabular" style="color: var(--sa-text-muted);">
                        {{ number_format($item->min_stock, 0, ',', '.') }} {{ $item->unit }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <x-stock-badge :item="$item" />
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                        <div class="inline-flex items-center justify-end gap-1.5">
                            <a href="{{ route('items.show', $item) }}" class="sa-btn-sand px-2.5 py-1.5 text-xs" title="Detail barang">
                                <x-icon name="eye" class="w-3.5 h-3.5" />
                                <span class="hidden sm:inline">Detail</span>
                            </a>

                            @if(auth()->user()->isOwner())
                                <a href="{{ route('items.edit', $item) }}" class="sa-btn-sand px-2.5 py-1.5 text-xs" title="Ubah barang">
                                    <x-icon name="edit" class="w-3.5 h-3.5" />
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('items.destroy', $item) }}"
                                    data-confirm-title="Hapus Barang"
                                    data-confirm-message="Barang {{ $item->name }} akan dihapus dari daftar aktif. Riwayat transaksi lama tetap tersimpan."
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sa-btn-danger px-2.5 py-1.5 text-xs" title="Hapus barang">
                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$items" />
    @endif
@endsection
