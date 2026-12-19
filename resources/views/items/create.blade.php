@extends('layouts.app')

@section('page_title', 'Tambah Barang Baru')

@section('content')
    <div class="max-w-2xl space-y-5">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Daftarkan barang baru beserta batas minimum untuk pemantauan otomatis.
            </p>
            <a href="{{ route('items.index') }}" class="sa-btn-sand text-xs">Kembali</a>
        </div>

        <div class="sa-card p-6 sm:p-8">
            <form method="POST" action="{{ route('items.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input
                        name="sku"
                        label="Kode SKU"
                        placeholder="Contoh: BPK010"
                        required
                    />

                    <div class="space-y-1.5">
                        <label for="category_id" class="block text-sm font-medium" style="color: var(--sa-text-heading);">Kategori</label>
                        <select id="category_id" name="category_id" class="sa-input">
                            <option value="">Tanpa kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>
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
                    placeholder="Contoh: Tepung Terigu Protein Sedang 1 kg"
                    required
                />

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <x-form-input
                        name="unit"
                        label="Satuan"
                        placeholder="pcs, kg, dus"
                        required
                    />

                    <x-form-input
                        name="initial_stock"
                        label="Stok Awal"
                        type="number"
                        min="0"
                        value="0"
                        helper="Tercatat otomatis sebagai transaksi masuk awal"
                        required
                    />

                    <x-form-input
                        name="min_stock"
                        label="Batas Minimum"
                        type="number"
                        min="0"
                        value="10"
                        helper="Peringatan muncul bila stok kurang atau sama"
                        required
                    />
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3" style="border-top: 1px solid var(--sa-border-hairline);">
                    <a href="{{ route('items.index') }}" class="sa-btn-sand">Batal</a>
                    <button type="submit" class="sa-btn-primary">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
@endsection
