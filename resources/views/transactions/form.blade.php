@extends('layouts.app')

@php
    $isInbound = $type === 'in';
    $title = $isInbound ? 'Catat Barang Masuk' : 'Catat Barang Keluar';
    $formAction = $isInbound ? route('transactions.in.store') : route('transactions.out.store');
    $currentSelection = old('item_id', $selectedItemId);
@endphp

@section('page_title', $title)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm" style="color: var(--sa-text-muted);">
                    @if($isInbound)
                        Penambahan stok otomatis tercatat dalam riwayat transaksi.
                    @else
                        Pengurangan stok diverifikasi agar jumlah keluar tidak melebihi stok tersedia.
                    @endif
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('transactions.in.create') }}" class="{{ $isInbound ? 'sa-btn-primary' : 'sa-btn-sand' }} text-xs px-3.5 py-1.5">Masuk</a>
                    <a href="{{ route('transactions.out.create') }}" class="{{ ! $isInbound ? 'sa-btn-primary' : 'sa-btn-sand' }} text-xs px-3.5 py-1.5">Keluar</a>
                </div>
            </div>

            <div class="sa-card p-6 sm:p-8">
                <form id="sa-transaction-form" method="POST" action="{{ $formAction }}" class="space-y-5">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="item_id" class="block text-sm font-medium" style="color: var(--sa-text-heading);">
                            Pilih Barang <span style="color: var(--sa-ember-orange);">*</span>
                        </label>
                        <select id="item_id" name="item_id" class="sa-input" required>
                            <option value="">Pilih barang dari daftar</option>
                            @foreach($items as $item)
                                <option
                                    value="{{ $item->id }}"
                                    data-stock="{{ $item->current_stock }}"
                                    data-min="{{ $item->min_stock }}"
                                    data-unit="{{ $item->unit }}"
                                    data-sku="{{ $item->sku }}"
                                    @selected((string) $currentSelection === (string) $item->id)
                                >
                                    {{ $item->sku }} | {{ $item->name }} (Stok: {{ number_format($item->current_stock, 0, ',', '.') }} {{ $item->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <p class="text-xs font-medium" style="color: var(--sa-badge-empty-text);">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-form-input
                            name="quantity"
                            label="{{ $isInbound ? 'Jumlah Masuk' : 'Jumlah Keluar' }}"
                            type="number"
                            min="1"
                            placeholder="Masukkan jumlah lebih dari 0"
                            required
                        />

                        <x-form-input
                            name="transacted_at"
                            label="Tanggal & Waktu Transaksi"
                            type="datetime-local"
                            :value="now()->format('Y-m-d\TH:i')"
                            required
                        />
                    </div>

                    <div class="space-y-1.5">
                        <label for="note" class="block text-sm font-medium" style="color: var(--sa-text-heading);">Catatan (Opsional)</label>
                        <textarea
                            id="note"
                            name="note"
                            rows="3"
                            maxlength="255"
                            placeholder="{{ $isInbound ? 'Contoh: Pembelian dari pemasok pagi' : 'Contoh: Penjualan etalase atau pesanan mitra' }}"
                            class="sa-input"
                        >{{ old('note') }}</textarea>
                        @error('note')
                            <p class="text-xs font-medium" style="color: var(--sa-badge-empty-text);">{{ $message }}</p>
                        @enderror
                    </div>

                    <p id="sa-client-stock-error" class="hidden text-xs font-medium rounded-[10px] px-3.5 py-2.5" style="background-color: var(--sa-bg-stone); color: var(--sa-alert-red); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);"></p>

                    <div class="flex items-center justify-end gap-2.5 pt-3" style="border-top: 1px solid var(--sa-border-hairline);">
                        <a href="{{ route('transactions.index') }}" class="sa-btn-sand">Batal</a>
                        <button type="submit" class="sa-btn-primary">
                            {{ $isInbound ? 'Simpan Barang Masuk' : 'Simpan Barang Keluar' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Live Stock Preview Panel --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="sa-card p-6 space-y-4">
                <h2 class="text-base font-semibold" style="color: var(--sa-text-primary);">Simulasi Perubahan Stok</h2>
                <div id="sa-preview-empty" class="sa-stone-panel p-4 text-xs leading-relaxed" style="color: var(--sa-text-muted);">
                    Pilih barang dan masukkan jumlah untuk melihat perkiraan stok sesudah transaksi.
                </div>

                <div id="sa-preview-body" class="hidden space-y-3">
                    <div class="sa-stone-panel p-4 space-y-2">
                        <span id="sa-preview-sku" class="inline-block text-xs font-medium" style="color: var(--sa-text-muted);"></span>
                        <div class="flex items-center justify-between text-sm">
                            <span style="color: var(--sa-text-muted);">Stok Sebelum</span>
                            <strong id="sa-preview-before" class="sa-tabular" style="color: var(--sa-text-primary);"></strong>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span style="color: var(--sa-text-muted);">Perkiraan Sesudah</span>
                            <strong id="sa-preview-after" class="sa-tabular" style="color: var(--sa-text-primary);"></strong>
                        </div>
                        <div class="flex items-center justify-between text-xs pt-1" style="border-top: 1px solid var(--sa-border-hairline);">
                            <span style="color: var(--sa-text-muted);">Batas Minimum</span>
                            <span id="sa-preview-min" class="sa-tabular" style="color: var(--sa-text-muted);"></span>
                        </div>
                    </div>

                    <p id="sa-preview-status" class="text-xs font-medium rounded-[8px] px-3 py-2"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const type = @json($type);
            const itemSelect = document.getElementById('item_id');
            const qtyInput = document.getElementById('quantity');
            const form = document.getElementById('sa-transaction-form');
            const clientErr = document.getElementById('sa-client-stock-error');

            const emptyBox = document.getElementById('sa-preview-empty');
            const bodyBox = document.getElementById('sa-preview-body');
            const skuEl = document.getElementById('sa-preview-sku');
            const beforeEl = document.getElementById('sa-preview-before');
            const afterEl = document.getElementById('sa-preview-after');
            const minEl = document.getElementById('sa-preview-min');
            const statusEl = document.getElementById('sa-preview-status');

            function updatePreview() {
                const option = itemSelect.options[itemSelect.selectedIndex];
                if (!option || !option.value) {
                    emptyBox.classList.remove('hidden');
                    bodyBox.classList.add('hidden');
                    clientErr.classList.add('hidden');
                    return;
                }

                const stock = parseInt(option.dataset.stock || '0', 10);
                const min = parseInt(option.dataset.min || '0', 10);
                const unit = option.dataset.unit || '';
                const sku = option.dataset.sku || '';
                const qty = parseInt(qtyInput.value || '0', 10);

                emptyBox.classList.add('hidden');
                bodyBox.classList.remove('hidden');

                skuEl.textContent = 'SKU ' + sku;
                beforeEl.textContent = stock.toLocaleString('id-ID') + ' ' + unit;
                minEl.textContent = min.toLocaleString('id-ID') + ' ' + unit;

                const validQty = isNaN(qty) || qty < 0 ? 0 : qty;
                const after = type === 'in' ? stock + validQty : stock - validQty;
                afterEl.textContent = after.toLocaleString('id-ID') + ' ' + unit;

                if (type === 'out' && validQty > stock) {
                    afterEl.style.color = 'var(--sa-alert-red)';
                    statusEl.style.backgroundColor = 'var(--sa-bg-stone)';
                    statusEl.style.boxShadow = 'inset 0 0 0 1px var(--sa-border-hairline)';
                    statusEl.style.color = 'var(--sa-alert-red)';
                    statusEl.textContent = 'Jumlah keluar melebihi stok tersedia (' + stock.toLocaleString('id-ID') + ' ' + unit + ').';
                } else if (after <= min) {
                    afterEl.style.color = 'var(--sa-gold)';
                    statusEl.style.backgroundColor = 'var(--sa-bg-stone)';
                    statusEl.style.boxShadow = 'inset 0 0 0 1px var(--sa-border-hairline)';
                    statusEl.style.color = 'var(--sa-gold)';
                    statusEl.textContent = 'Setelah transaksi ini, stok berada pada kondisi menipis.';
                } else {
                    afterEl.style.color = 'var(--sa-grass)';
                    statusEl.style.backgroundColor = 'var(--sa-bg-stone)';
                    statusEl.style.boxShadow = 'inset 0 0 0 1px var(--sa-border-hairline)';
                    statusEl.style.color = 'var(--sa-grass)';
                    statusEl.textContent = 'Setelah transaksi ini, stok tetap berada di atas batas minimum.';
                }

                clientErr.classList.add('hidden');
            }

            itemSelect.addEventListener('change', updatePreview);
            qtyInput.addEventListener('input', updatePreview);

            form.addEventListener('submit', function (event) {
                const option = itemSelect.options[itemSelect.selectedIndex];
                if (!option || !option.value) return;
                const stock = parseInt(option.dataset.stock || '0', 10);
                const unit = option.dataset.unit || '';
                const qty = parseInt(qtyInput.value || '0', 10);

                if (type === 'out' && qty > stock) {
                    event.preventDefault();
                    clientErr.textContent = 'Transaksi ditolak: jumlah keluar (' + qty + ' ' + unit + ') melebihi stok tersedia (' + stock + ' ' + unit + ').';
                    clientErr.classList.remove('hidden');
                }
            });

            updatePreview();
        })();
    </script>
@endsection
