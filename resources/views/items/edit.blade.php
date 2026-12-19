@extends('layouts.app')

@section('page_title', 'Ubah Data Barang')

@section('content')
    <div class="max-w-2xl space-y-5">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Perbarui informasi barang dan batas minimum. Jumlah stok hanya dapat berubah melalui transaksi.
            </p>
            <a href="{{ route('items.show', $item) }}" class="sa-btn-sand text-xs">Lihat Detail</a>
        </div>

        <div class="sa-card p-6 sm:p-8">
            <form method="POST" action="{{ route('items.update', $item) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input
                        name="sku"
                        label="Kode SKU"
                        :value="$item->sku"
                        required
                    />

                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-sm font-medium" style="color: var(--sa-text-heading);">Kategori</label>
                        <select id="category_id" name="category_id" class="sa-input">
                            <option value="">Tanpa kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-xs font-medium" style="color: var(--sa-badge-empty-text);">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-form-input
                    name="name"
                    label="Nama Barang"
                    :value="$item->name"
                    required
                />

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-form-input
                        name="unit"
                        label="Satuan"
                        :value="$item->unit"
                        required
                    />

                    <x-form-input
                        name="current_stock_display"
                        label="Stok Saat Ini (Terkunci)"
                        :value="number_format($item->current_stock, 0, ',', '.').' '.$item->unit"
                        helper="Ubah stok lewat menu Barang Masuk atau Keluar"
                        readonly
                    />

                    <x-form-input
                        name="min_stock"
                        label="Batas Minimum"
                        type="number"
                        min="0"
                        :value="$item->min_stock"
                        required
                    />
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3" style="border-top: 1px solid var(--sa-border-hairline);">
                    <a href="{{ route('items.index') }}" class="sa-btn-sand">Batal</a>
                    <button type="submit" class="sa-btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
