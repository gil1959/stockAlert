@extends('layouts.app')

@section('page_title', 'Tambah Pengguna Baru')

@section('content')
    <div class="max-w-xl space-y-5">
        <div class="flex items-center justify-between gap-3">
            <p class="text-sm" style="color: var(--sa-text-muted);">
                Buat akun baru untuk staf atau pemilik usaha.
            </p>
            <a href="{{ route('users.index') }}" class="sa-btn-sand text-xs">Kembali</a>
        </div>

        <div class="sa-card p-6 sm:p-8">
            <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
                @csrf

                <x-form-input
                    name="name"
                    label="Nama Lengkap"
                    placeholder="Contoh: Budi Santoso"
                    required
                />

                <x-form-input
                    name="email"
                    label="Alamat Email"
                    type="email"
                    placeholder="staf@usahaanda.id"
                    required
                />

                <div class="space-y-1.5">
                    <label for="role" class="block text-sm font-medium" style="color: var(--sa-text-heading);">
                        Peran Pengguna <span style="color: var(--sa-ember-orange);">*</span>
                    </label>
                    <select id="role" name="role" class="sa-input" required>
                        <option value="staff" @selected(old('role', 'staff') === 'staff')>Staf (Catat transaksi & pantau stok)</option>
                        <option value="owner" @selected(old('role') === 'owner')>Pemilik (Akses penuh termasuk kelola barang & pengguna)</option>
                    </select>
                    @error('role')
                        <p class="text-xs font-medium" style="color: var(--sa-badge-empty-text);">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input
                        name="password"
                        label="Password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        required
                    />

                    <x-form-input
                        name="password_confirmation"
                        label="Konfirmasi Password"
                        type="password"
                        placeholder="Ulangi password"
                        required
                    />
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3" style="border-top: 1px solid var(--sa-border-hairline);">
                    <a href="{{ route('users.index') }}" class="sa-btn-sand">Batal</a>
                    <button type="submit" class="sa-btn-primary">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
@endsection
