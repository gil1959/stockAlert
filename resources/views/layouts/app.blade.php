<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | StokAlert</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('stokalert_theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = saved || (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased">
    @php
        $user = auth()->user();
        $isOwner = $user?->isOwner() ?? false;
        $lowCount = $sidebarLowStockCount ?? 0;
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile sidebar backdrop --}}
        <div id="sa-sidebar-backdrop" class="hidden fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

        {{-- Left Sidebar --}}
        <aside
            id="sa-sidebar"
            class="fixed inset-y-0 left-0 z-40 w-[260px] flex flex-col -translate-x-full lg:translate-x-0 transition-transform duration-200"
            style="background-color: var(--sa-bg-stone); border-right: 1px solid var(--sa-border-hairline);"
        >
            {{-- Brand header --}}
            <div class="h-16 px-5 flex items-center justify-between" style="border-bottom: 1px solid var(--sa-border-hairline);">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="h-9 w-9 rounded-[10px] flex items-center justify-center shrink-0" style="background-color: var(--sa-btn-dark-bg); color: var(--sa-btn-dark-text);">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </span>
                    <div>
                        <span class="block text-base font-semibold tracking-tight" style="color: var(--sa-text-primary);">StokAlert</span>
                        <span class="block text-[11px]" style="color: var(--sa-text-muted);">Inventaris UMKM</span>
                    </div>
                </a>

                <button id="sa-sidebar-close" type="button" class="lg:hidden p-1.5 rounded-[8px]" style="color: var(--sa-text-muted);" aria-label="Tutup menu">
                    <x-icon name="close" class="w-5 h-5" />
                </button>
            </div>

            {{-- Navigation links --}}
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6" aria-label="Navigasi utama">
                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider" style="color: var(--sa-text-muted);">Ringkasan</p>

                    <a href="{{ route('dashboard') }}" class="sa-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="dashboard" class="w-4 h-4 shrink-0" />
                            <span>Dashboard</span>
                        </span>
                    </a>

                    <a href="{{ route('items.low-stock') }}" class="sa-nav-link {{ request()->routeIs('items.low-stock') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="alert" class="w-4 h-4 shrink-0" />
                            <span>Stok Menipis</span>
                        </span>
                        @if($lowCount > 0)
                            <span class="inline-flex items-center justify-center rounded-full px-2 py-0.5 text-[11px] font-semibold sa-tabular" style="background-color: var(--sa-bg-card); color: var(--sa-alert-red); box-shadow: inset 0 0 0 1px var(--sa-border-hairline);">
                                {{ $lowCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <div class="space-y-1">
                    <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider" style="color: var(--sa-text-muted);">Persediaan</p>

                    <a href="{{ route('items.index') }}" class="sa-nav-link {{ request()->routeIs('items.index', 'items.create', 'items.edit', 'items.show') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="box" class="w-4 h-4 shrink-0" />
                            <span>Data Barang</span>
                        </span>
                    </a>

                    <a href="{{ route('transactions.in.create') }}" class="sa-nav-link {{ request()->routeIs('transactions.in.*') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="arrow-down-left" class="w-4 h-4 shrink-0" />
                            <span>Barang Masuk</span>
                        </span>
                    </a>

                    <a href="{{ route('transactions.out.create') }}" class="sa-nav-link {{ request()->routeIs('transactions.out.*') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="arrow-up-right" class="w-4 h-4 shrink-0" />
                            <span>Barang Keluar</span>
                        </span>
                    </a>

                    <a href="{{ route('transactions.index') }}" class="sa-nav-link {{ request()->routeIs('transactions.index') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-2.5">
                            <x-icon name="history" class="w-4 h-4 shrink-0" />
                            <span>Riwayat Transaksi</span>
                        </span>
                    </a>
                </div>

                @if($isOwner)
                    <div class="space-y-1">
                        <p class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider" style="color: var(--sa-text-muted);">Pengaturan Pemilik</p>

                        <a href="{{ route('categories.index') }}" class="sa-nav-link {{ request()->routeIs('categories.*') ? 'is-active' : '' }}">
                            <span class="flex items-center gap-2.5">
                                <x-icon name="tag" class="w-4 h-4 shrink-0" />
                                <span>Kategori</span>
                            </span>
                        </a>

                        <a href="{{ route('users.index') }}" class="sa-nav-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                            <span class="flex items-center gap-2.5">
                                <x-icon name="users" class="w-4 h-4 shrink-0" />
                                <span>Kelola Pengguna</span>
                            </span>
                        </a>
                    </div>
                @endif
            </nav>

            {{-- User Footer --}}
            <div class="p-3" style="border-top: 1px solid var(--sa-border-hairline);">
                <div class="sa-card p-3 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="h-9 w-9 rounded-full flex items-center justify-center text-xs font-semibold shrink-0" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary);">
                            {{ strtoupper(mb_substr($user->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold truncate" style="color: var(--sa-text-primary);">{{ $user->name }}</p>
                            <p class="text-xs truncate" style="color: var(--sa-text-muted);">
                                {{ $isOwner ? 'Pemilik Usaha' : 'Staf Gudang' }}
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sa-btn-sand w-full justify-center text-xs py-2">
                            <x-icon name="logout" class="w-3.5 h-3.5" />
                            <span>Keluar Sesi</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex-1 lg:pl-[260px] flex flex-col min-w-0">
            {{-- Top Navbar --}}
            <header class="sticky top-0 z-20 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 backdrop-blur-md" style="background-color: color-mix(in srgb, var(--sa-bg-canvas) 88%, transparent); border-bottom: 1px solid var(--sa-border-hairline);">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="sa-sidebar-open" type="button" class="lg:hidden p-2 rounded-[10px]" style="background-color: var(--sa-bg-stone); color: var(--sa-text-primary);" aria-label="Buka menu navigasi">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-semibold truncate tracking-tight" style="color: var(--sa-text-primary);">
                            @yield('page_title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    <a href="{{ route('transactions.in.create') }}" class="hidden sm:inline-flex sa-btn-sand text-xs px-3.5 py-2">
                        <x-icon name="arrow-down-left" class="w-3.5 h-3.5" />
                        <span>Catat Masuk</span>
                    </a>
                    <a href="{{ route('transactions.out.create') }}" class="hidden md:inline-flex sa-btn-primary text-xs px-3.5 py-2">
                        <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
                        <span>Catat Keluar</span>
                    </a>

                    <button type="button" data-theme-toggle class="sa-btn-sand text-xs px-3 py-2" aria-label="Ubah tema tampilan">
                        <span data-icon-sun class="hidden">
                            <x-icon name="sun" class="w-4 h-4" />
                        </span>
                        <span data-icon-moon>
                            <x-icon name="moon" class="w-4 h-4" />
                        </span>
                        <span data-theme-label class="hidden sm:inline">Mode Gelap</span>
                    </button>
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-[1240px] w-full mx-auto space-y-6">
                @if(session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif

                @if(session('low_stock_warning'))
                    <x-alert type="warning" title="Peringatan Stok Minimum" :message="session('low_stock_warning')" />
                @endif

                @if(session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Accessible Confirmation Dialog --}}
    <dialog id="sa-confirm-dialog" class="rounded-[12px] p-0 max-w-md w-[calc(100%-2rem)] m-auto backdrop:bg-black/45" style="background-color: var(--sa-bg-card); color: var(--sa-text-body); box-shadow: var(--sa-shadow-elevated), inset 0 0 0 1px var(--sa-border-hairline);">
        <div class="p-6 space-y-4">
            <div class="flex items-start gap-3">
                <span class="h-10 w-10 rounded-full flex items-center justify-center shrink-0" style="background-color: var(--sa-badge-empty-bg); color: var(--sa-badge-empty-text);">
                    <x-icon name="alert" class="w-5 h-5" />
                </span>
                <div class="space-y-1">
                    <h2 id="sa-confirm-title" class="text-base font-semibold" style="color: var(--sa-text-primary);">Konfirmasi Tindakan</h2>
                    <p id="sa-confirm-message" class="text-sm leading-relaxed" style="color: var(--sa-text-body);">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2">
                <button id="sa-confirm-cancel" type="button" class="sa-btn-sand">Batal</button>
                <button id="sa-confirm-accept" type="button" class="sa-btn-danger">Ya, Lanjutkan</button>
            </div>
        </div>
    </dialog>
</body>
</html>
