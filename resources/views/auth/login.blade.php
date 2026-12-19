@extends('layouts.guest')

@section('title', 'Masuk | StokAlert')

@section('content')
<div class="min-h-screen grid lg:grid-cols-12" style="background-color: var(--sa-bg-canvas);">
    {{-- Left column: Login form --}}
    <div class="lg:col-span-6 flex flex-col justify-between px-6 py-8 sm:px-12 lg:px-16">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="h-9 w-9 rounded-[10px] flex items-center justify-center" style="background-color: var(--sa-btn-dark-bg); color: var(--sa-btn-dark-text);">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </span>
                <div>
                    <span class="block text-base font-semibold tracking-tight" style="color: var(--sa-text-primary);">StokAlert</span>
                    <span class="block text-xs" style="color: var(--sa-text-muted);">Inventaris UMKM</span>
                </div>
            </div>

            <button type="button" data-theme-toggle class="sa-btn-sand text-xs px-3 py-2" aria-label="Ubah tema tampilan">
                <span data-icon-sun class="hidden">
                    <x-icon name="sun" class="w-4 h-4" />
                </span>
                <span data-icon-moon>
                    <x-icon name="moon" class="w-4 h-4" />
                </span>
                <span data-theme-label>Mode Gelap</span>
            </button>
        </div>

        <div class="w-full max-w-md mx-auto my-10 space-y-6">
            <div class="space-y-2">
                <h1 class="text-3xl font-semibold tracking-tight" style="color: var(--sa-text-primary);">Masuk ke StokAlert</h1>
                <p class="text-[15px] leading-relaxed" style="color: var(--sa-text-body);">
                    Pantau persediaan barang, catat transaksi masuk dan keluar, serta terima peringatan stok minimum secara otomatis.
                </p>
            </div>

            @if(session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif

            @if($errors->any())
                <x-alert type="error" :message="$errors->first()" />
            @endif

            <div class="sa-card p-6 sm:p-8 space-y-5">
                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf

                    <x-form-input
                        name="email"
                        label="Alamat Email"
                        type="email"
                        placeholder="nama@usahaanda.id"
                        autocomplete="email"
                        required
                    />

                    <x-form-input
                        name="password"
                        label="Password"
                        type="password"
                        placeholder="Masukkan password akun"
                        autocomplete="current-password"
                        required
                    />

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-sm cursor-pointer" style="color: var(--sa-text-body);">
                            <input type="checkbox" name="remember" value="1" class="rounded border" style="accent-color: var(--sa-btn-dark-bg);">
                            <span>Ingat sesi masuk</span>
                        </label>
                    </div>

                    <button type="submit" class="sa-btn-primary w-full justify-center py-2.5">
                        Masuk ke Sistem
                    </button>
                </form>
            </div>

            {{-- Quick demo credentials helper --}}
            <div class="sa-stone-panel p-4 space-y-2.5">
                <p class="text-xs font-semibold" style="color: var(--sa-text-heading);">Akun Demo Pengujian</p>
                <div class="grid sm:grid-cols-2 gap-2">
                    <button
                        type="button"
                        onclick="document.getElementById('email').value='owner@stokalert.test';document.getElementById('password').value='password123';"
                        class="sa-card px-3 py-2 text-left hover:opacity-90 transition cursor-pointer"
                    >
                        <span class="block text-xs font-semibold" style="color: var(--sa-text-primary);">Pemilik Usaha</span>
                        <span class="block text-[11px] truncate" style="color: var(--sa-text-muted);">owner@stokalert.test</span>
                    </button>
                    <button
                        type="button"
                        onclick="document.getElementById('email').value='staff@stokalert.test';document.getElementById('password').value='password123';"
                        class="sa-card px-3 py-2 text-left hover:opacity-90 transition cursor-pointer"
                    >
                        <span class="block text-xs font-semibold" style="color: var(--sa-text-primary);">Staf Gudang</span>
                        <span class="block text-[11px] truncate" style="color: var(--sa-text-muted);">staff@stokalert.test</span>
                    </button>
                </div>
            </div>
        </div>

        <p class="text-xs" style="color: var(--sa-text-muted);">
            StokAlert | Sistem Informasi Inventaris UMKM
        </p>
    </div>

    {{-- Right column: Visual showcase panel --}}
    <div class="hidden lg:flex lg:col-span-6 p-6">
        <div class="relative w-full rounded-[24px] overflow-hidden flex flex-col justify-end p-8" style="background-color: #121212;">
            <img
                src="{{ asset('images/warehouse-hero.jpg') }}"
                alt="Rak penyimpanan persediaan barang gudang UMKM"
                class="absolute inset-0 w-full h-full object-cover opacity-55"
            >
            <div class="absolute inset-0" style="background: rgba(18, 18, 18, 0.45);"></div>

            <div class="relative z-10 max-w-lg space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-[12px] p-4" style="background-color: rgba(18, 18, 18, 0.78); border: 1px solid rgba(255, 255, 255, 0.14);">
                        <div class="flex items-center gap-2 text-xs font-medium text-[#ffcd6c]">
                            <x-icon name="alert" class="w-4 h-4" />
                            <span>Peringatan Dini</span>
                        </div>
                        <p class="mt-2 text-sm text-[#fbfaf9] leading-snug">
                            Evaluasi otomatis saat stok menyentuh batas minimum barang.
                        </p>
                    </div>
                    <div class="rounded-[12px] p-4" style="background-color: rgba(18, 18, 18, 0.78); border: 1px solid rgba(255, 255, 255, 0.14);">
                        <div class="flex items-center gap-2 text-xs font-medium text-[#00c978]">
                            <x-icon name="history" class="w-4 h-4" />
                            <span>Riwayat Terjaga</span>
                        </div>
                        <p class="mt-2 text-sm text-[#fbfaf9] leading-snug">
                            Stok berubah hanya lewat transaksi masuk dan keluar yang atomik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
