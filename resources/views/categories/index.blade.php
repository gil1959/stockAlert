@extends('layouts.app')

@section('page_title', 'Kelola Kategori')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Add category form --}}
        <div class="lg:col-span-4">
            <div class="sa-card p-6 space-y-4">
                <div>
                    <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Tambah Kategori</h2>
                    <p class="text-xs mt-0.5" style="color: var(--sa-text-muted);">
                        Kelompokkan barang agar lebih mudah dicari dan difilter.
                    </p>
                </div>

                <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                    @csrf

                    <x-form-input
                        name="name"
                        label="Nama Kategori"
                        placeholder="Contoh: Bumbu Dapur"
                        required
                    />

                    <button type="submit" class="sa-btn-primary w-full justify-center">
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>Simpan Kategori</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Category list --}}
        <div class="lg:col-span-8 space-y-3">
            @if($categories->isEmpty())
                <div class="sa-card p-8 text-center space-y-2">
                    <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Belum ada kategori</h2>
                    <p class="text-xs" style="color: var(--sa-text-muted);">Tambahkan kategori pertama melalui formulir di samping.</p>
                </div>
            @else
                <x-table :headers="[
                    ['label' => 'Nama Kategori'],
                    ['label' => 'Jumlah Barang'],
                    ['label' => 'Aksi', 'class' => 'text-right'],
                ]">
                    @foreach($categories as $category)
                        <tr class="sa-table-row">
                            <td class="px-5 py-3.5">
                                <form method="POST" action="{{ route('categories.update', $category) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ $category->name }}"
                                        class="sa-input py-1.5 text-sm max-w-xs"
                                        required
                                    >
                                    <button type="submit" class="sa-btn-sand px-3 py-1.5 text-xs shrink-0">Simpan</button>
                                </form>
                            </td>
                            <td class="px-5 py-3.5 text-sm sa-tabular" style="color: var(--sa-text-muted);">
                                {{ number_format($category->items_count, 0, ',', '.') }} barang
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $category) }}"
                                    data-confirm-title="Hapus Kategori"
                                    data-confirm-message="Kategori {{ $category->name }} akan dihapus. Barang yang memakai kategori ini akan berubah menjadi tanpa kategori."
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sa-btn-danger px-3 py-1.5 text-xs">
                                        <x-icon name="trash" class="w-3.5 h-3.5" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </div>
    </div>
@endsection
