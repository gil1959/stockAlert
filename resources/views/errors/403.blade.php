@extends('layouts.guest')

@section('title', '403 | Akses Ditolak')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 py-12" style="background-color: var(--sa-bg-canvas);">
    <div class="sa-card max-w-md w-full p-8 text-center space-y-5">
        <div class="h-12 w-12 rounded-full mx-auto flex items-center justify-center" style="background-color: var(--sa-badge-empty-bg); color: var(--sa-badge-empty-text);">
            <x-icon name="shield" class="w-6 h-6" />
        </div>
        <div class="space-y-2">
            <h1 class="text-3xl font-semibold tracking-tight sa-tabular" style="color: var(--sa-text-primary);">403 | Akses Ditolak</h1>
            <p class="text-sm leading-relaxed" style="color: var(--sa-text-body);">
                Halaman ini hanya dapat diakses oleh akun Pemilik Usaha. Hubungi pemilik apabila Anda memerlukan akses tambahan.
            </p>
        </div>
        <div class="flex items-center justify-center gap-2.5">
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="sa-btn-primary">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
