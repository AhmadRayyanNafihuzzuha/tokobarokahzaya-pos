<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SEMBAKOPOS') }} @yield('title')}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        body {
            @apply bg-gray-50 text-gray-900;
        }
        .sidebar {
            @apply fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white transform -translate-x-full transition-transform duration-300 lg:relative lg:translate-x-0;
        }
        .sidebar-open {
            @apply translate-x-0;
        }
        .main-content {
            @apply ml-0 lg:ml-64 p-4;
        }
        .nav-item {
            @apply flex items-center px-4 py-3 text-sm font-medium text-gray-300 transition-colors duration-200 hover:bg-gray-800 hover:text-white;
        }
        .nav-item.active {
            @apply bg-blue-600 text-white;
        }
        .nav-item:hover {
            @apply text-white;
        }
    </style>
</head>
<body @class(['antialiased' => true])>

    {{-- Mobile sidebar overlay --}}

    {{-- Sidebar --}}
    <aside x-data="{ open: false }" class="sidebar" x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
        <div class="p-4 border-b border-gray-800">
            <h1 class="text-xl font-bold text-white tracking-tight">SEMBAKOPOS</h1>
            <p class="text-xs text-gray-400 mt-1">Point of Sales &amp; Inventory</p>
        </div>

        <nav class="mt-6 px-2 space-y-1">
            <div class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Navigasi</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            <a href="#" class="nav-item">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                POS Kasir
            </a>

            <a href="{{ route('master.products.index') }}" class="nav-item {{ request()->routeIs('master.products*') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Produk &amp; Inventaris
            </a>

            <a href="{{ route('master.categories.index') }}" class="nav-item {{ request()->routeIs('master.categories*') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Kategori
            </a>

            <a href="{{ route('master.units.index') }}" class="nav-item {{ request()->routeIs('master.units*') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Satuan
            </a>

            <a href="{{ route('master.suppliers.index') }}" class="nav-item {{ request()->routeIs('master.suppliers*') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Supplier
            </a>

            <a href="{{ route('inventory.movements.index') }}" class="nav-item {{ request()->routeIs('inventory*') ? 'active' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2m-2 2h2a2 2 0 012 2v6a2 2 0 01-2 2z"></path></svg>
                Inventaris
            </a>

            <a href="#" class="nav-item">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Keuangan
            </a>

            <a href="#" class="nav-item">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Laporan
            </a>

            <div class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mt-6 mb-3">Sistem</div>

            <a href="#" class="nav-item">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.772 2.184-1.772 2.61 0a.5.5 0 00.392.392c1.772.426 1.772 2.184 0 2.61a.5.5 0 00-.392.392c-1.772-.426-2.184-.426-2.61 0a.5.5 0 00-.392-.392c.426-1.772-.426-2.184 0-2.61zM3.343 6.343c-.426 1.772-.426 2.184 0 2.61a.5.5 0 00.392.392c1.772.426 1.772 2.184 0 2.61a.5.5 0 00.392-.392c.426-1.772.426-2.184 0-2.61a.5.5 0 00-.392-.392c-1.772-.426-2.184-.426-2.61 0a.5.5 0 00-.392.392zM13.646 7.646c1.772-.426 2.184-.426 2.61 0a.5.5 0 00.392.392c.426 1.772-.426 2.184 0 2.61a.5.5 0 00-.392.392c-1.772.426-2.184.426-2.61 0a.5.5 0 00-.392-.392c-.426-1.772.426-2.184 0-2.61zM4.317 16.325a.5.5 0 00-.392.392c-1.772.426-1.772 2.184 0 2.61a.5.5 0 00.392.392c1.772-.426 2.184-.426 2.61 0a.5.5 0 00.392-.392c-.426-1.772-.426-2.184 0-2.61a.5.5 0 00-.392-.392zM16.325 7.646a.5.5 0 00-.392-.392c-1.772-.426-2.184-.426-2.61 0a.5.5 0 00-.392.392c.426 1.772-.426 2.184 0 2.61a.5.5 0 00.392.392c1.772-.426 2.184-.426 2.61 0a.5.5 0 00.392-.392c-.426-1.772-.426-2.184 0-2.61z"></path></svg>
                Pengaturan
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gray-700 flex-shrink-0"></div>
                <div>
                    <p class="text-sm font-medium text-white">Cashier</p>
                    <p class="text-xs text-gray-400">login di kasir</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div x-show="open" x-transition class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click.away="open = false"></div>

    {{-- Main Content --}}
    <main class="main-content">
        {{-- Header --}}
        <header class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $title ?? 'Dashboard' }}</h2>
                <p class="text-sm text-gray-500">{{ $subtitle ?? '' }}</p>
            </div>

            <div class="flex items-center gap-3">
                <!-- Mobile menu toggle -->
                <button @click="open = !open" class="lg:hidden p-2 text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>

                <div class="text-right hidden lg:block">
                    @auth
                        <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->role->name ?? 'Cashier' }}</p>
                    @else
                        <p class="text-sm font-medium text-gray-900">Pengunjung</p>
                        <p class="text-xs text-gray-500">Belum login</p>
                    @endauth
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Breadcrumb --}}
        @if ($breadcrumb ?? false)
            <nav class="mb-6 flex items-center space-x-2 text-sm text-gray-500">
                <a href="{{ route('dashboard') }}" class="hover:text-gray-900">Dashboard</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">{{ $breadcrumb }}</span>
            </nav>
        @endif

        {{-- Content --}}
        @yield('content')

        @livewireScripts
    </main>

</body>
</html>
