<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RasaKita - Pusat Makanan, Nikmati Rasanya')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c', 500: '#f97316', 600: '#ea580c', 700: '#c2410c', 800: '#9a3412', 900: '#7c2d12' },
                        brand: { orange: '#e8503a', lightOrange: '#fff1ee', warmBg: '#fef8f6', dark: '#1e293b', footer: '#111827' }
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fafbfc; color: #1e293b; }
        .btn-brand { background-color: #e8503a; color: #ffffff; transition: all 0.2s ease-in-out; }
        .btn-brand:hover { background-color: #d13e28; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(232, 80, 58, 0.35); }
        .text-brand { color: #e8503a; }
        @media print { .no-print { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-slate-50 antialiased overflow-x-clip">

    <!-- Top Progress Bar Saat Pindah Halaman -->
    <div id="top-loader" class="no-print fixed top-0 left-0 h-1 bg-gradient-to-r from-[#e8503a] via-amber-500 to-[#e8503a] z-50 transition-all duration-300 w-0 opacity-0 pointer-events-none"></div>

    <!-- Main Navigation Bar -->
    <header class="no-print sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo (Admin langsung ke Kelola Menu, Kasir langsung ke Dashboard Kasir) -->
                @php
                    $logoUrl = route('home');
                    if (auth()->check()) {
                        if (auth()->user()->role === 'admin') $logoUrl = route('admin.menus.index');
                        elseif (auth()->user()->role === 'kasir') $logoUrl = route('kasir.dashboard');
                    }
                @endphp
                <a href="{{ $logoUrl }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-600 border border-orange-200/50 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-kitchen-set text-xl text-[#e8503a]"></i>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">Rasa<span class="text-[#e8503a]">Kita</span></span>
                        <p class="text-[10px] font-medium text-slate-400 -mt-1 tracking-wide">Pusat Makanan, Nikmati Rasanya</p>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center space-x-5 whitespace-nowrap">
                    @if(auth()->check() && auth()->user()->role === 'kasir')
                        <a href="{{ route('kasir.dashboard') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('kasir.dashboard') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Dashboard</a>
                        <a href="{{ route('kasir.pos.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('kasir.pos.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">POS Kasir</a>
                        <a href="{{ route('kasir.pesanan.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('kasir.pesanan.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Konfirmasi Pesanan</a>
                        <a href="{{ route('kasir.laporan.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('kasir.laporan.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Laporan Penjualan</a>
                    @elseif(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.menus.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('admin.menus.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Kelola Menu</a>
                        <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('admin.reports.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Laporan Pelanggan</a>
                        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('admin.users.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Kelola Pengguna</a>
                    @else
                        <a href="{{ route('home') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Beranda</a>
                        <a href="{{ route('menu.index') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('menu.*') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Menu</a>
                        @auth
                            <a href="{{ route('order.history') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('order.history') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Riwayat Pesanan</a>
                        @endauth
                        <a href="{{ route('about') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('about') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Tentang Kami</a>
                        <a href="{{ route('contact') }}" class="text-sm font-semibold transition-colors {{ request()->routeIs('contact') ? 'text-[#e8503a] border-b-2 border-[#e8503a] pb-1' : 'text-slate-600 hover:text-[#e8503a]' }}">Kontak</a>
                    @endif
                </nav>

                <!-- Right Side Actions -->
                <div class="flex items-center gap-4">
                    @if(!auth()->check() || !in_array(auth()->user()->role, ['admin', 'kasir']))
                        @php
                            $cart = session()->get('cart', []);
                            $cartCount = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        <a href="{{ route('cart.index') }}" class="relative w-10 h-10 rounded-full flex items-center justify-center text-slate-700 hover:text-[#e8503a] hover:bg-orange-50 transition" title="Keranjang Pesanan">
                            <i class="fa-solid fa-cart-shopping text-lg"></i>
                            <span id="cart-badge" class="absolute -top-1 -right-1 bg-[#e8503a] text-white text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm {{ $cartCount > 0 ? '' : 'hidden' }}">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif

                    @auth
                        <div class="relative" id="user-dropdown-container">
                            <button 
                                type="button" 
                                id="user-dropdown-btn"
                                onclick="toggleUserDropdown(event)"
                                class="flex items-center gap-2 pl-3 pr-4 py-1.5 rounded-full border border-slate-200 hover:border-orange-300 bg-white transition shadow-sm cursor-pointer"
                            >
                                <div class="w-7 h-7 rounded-full bg-[#fff1ee] text-[#e8503a] flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-xs font-semibold text-slate-700 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                <i id="user-dropdown-chevron" class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200"></i>
                            </button>

                            <div 
                                id="user-dropdown-menu" 
                                class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50"
                            >
                                <div class="px-4 py-2 border-b border-slate-100">
                                    <p class="text-xs text-slate-400">Akun Aktif:</p>
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold rounded-full {{ in_array(auth()->user()->role, ['kasir', 'admin']) ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700' }} uppercase">
                                        Role: {{ auth()->user()->role }}
                                    </span>
                                    <a href="{{ route('profile.edit') }}" class="mt-2 flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition">
                                        <i class="fa-solid fa-user-pen text-slate-400"></i> Edit Profil Saya
                                    </a>
                                </div>

                                @if(auth()->user()->role === 'kasir')
                                    <a href="{{ route('kasir.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-gauge-high text-slate-400"></i> Dashboard</a>
                                    <a href="{{ route('kasir.pos.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-cash-register text-slate-400"></i> POS Kasir</a>
                                    <a href="{{ route('kasir.pesanan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-clipboard-check text-slate-400"></i> Konfirmasi Pesanan</a>
                                    <a href="{{ route('kasir.laporan.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-file-invoice-dollar text-slate-400"></i> Laporan Penjualan</a>
                                @elseif(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.menus.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-utensils text-slate-400"></i> Kelola Menu & Kategori</a>
                                    <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-chart-line text-slate-400"></i> Laporan Pelanggan</a>
                                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-users-gear text-slate-400"></i> Kelola Pengguna & Role</a>
                                @else
                                    <a href="{{ route('cart.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-cart-shopping text-slate-400"></i> Keranjang Pesanan</a>
                                    <a href="{{ route('order.history') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-orange-50 hover:text-[#e8503a] transition"><i class="fa-solid fa-clock-rotate-left text-slate-400"></i> Riwayat Transaksi</a>
                                @endif

                                <div class="border-t border-slate-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST" class="w-full">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition text-left cursor-pointer">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn-brand px-4 py-2 rounded-full text-xs font-bold tracking-wide shadow-sm flex items-center gap-1.5">
                            <i class="fa-regular fa-user"></i>
                            <span>Masuk / Daftar</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="no-print max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center p-4 mb-4 text-emerald-800 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm shadow-sm">
                <i class="fa-solid fa-circle-check text-emerald-500 text-lg mr-3"></i>
                <div class="font-medium">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center p-4 mb-4 text-rose-800 rounded-2xl bg-rose-50 border border-rose-200 text-sm shadow-sm">
                <i class="fa-solid fa-circle-xmark text-rose-500 text-lg mr-3"></i>
                <div class="font-medium">{{ session('error') }}</div>
            </div>
        @endif
        @if(session('warning'))
            <div class="flex items-center p-4 mb-4 text-amber-800 rounded-2xl bg-amber-50 border border-amber-200 text-sm shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg mr-3"></i>
                <div class="font-medium">{{ session('warning') }}</div>
            </div>
        @endif
        @if(session('info'))
            <div class="flex items-center p-4 mb-4 text-blue-800 rounded-2xl bg-blue-50 border border-blue-200 text-sm shadow-sm">
                <i class="fa-solid fa-circle-info text-blue-500 text-lg mr-3"></i>
                <div class="font-medium">{{ session('info') }}</div>
            </div>
        @endif
    </div>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="no-print relative overflow-hidden bg-[#0b1120] text-slate-300 mt-14 border-t border-slate-800/80">
        <!-- Ambient Glow Halus -->
        <div class="pointer-events-none absolute -top-24 right-16 w-64 h-64 rounded-full bg-[#e8503a]/10 blur-3xl"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

                <!-- Col 1: Brand & Deskripsi Singkat -->
                <div class="md:col-span-4 space-y-2.5">
                    <div class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#e8503a] to-orange-600 flex items-center justify-center text-white shadow-md shadow-orange-500/20 group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-kitchen-set text-base"></i>
                        </div>
                        <div>
                            <span class="text-xl font-black text-white tracking-tight">Rasa<span class="text-[#e8503a]">Kita</span></span>
                            <span class="ml-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">• Kuliner Nusantara</span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        Pusat Makanan, Nikmati Rasanya. Menyajikan aneka masakan nusantara pilihan dengan bahan segar dan higienis langsung ke meja Anda.
                    </p>
                </div>

                <!-- Col 2: Navigasi -->
                <div class="md:col-span-2">
                    <h4 class="text-[11px] font-extrabold text-white uppercase tracking-widest mb-3.5 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e8503a]"></span>
                        <span>Navigasi</span>
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        @if(auth()->check() && auth()->user()->role === 'kasir')
                            <li><a href="{{ route('kasir.dashboard') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Dashboard Kasir</span></a></li>
                            <li><a href="{{ route('kasir.pos.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>POS Kasir</span></a></li>
                            <li><a href="{{ route('kasir.pesanan.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Konfirmasi Pesanan</span></a></li>
                            <li><a href="{{ route('kasir.laporan.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Laporan & Struk</span></a></li>
                        @elseif(auth()->check() && auth()->user()->role === 'admin')
                            <li><a href="{{ route('admin.menus.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Kelola Daftar Menu</span></a></li>
                            <li><a href="{{ route('admin.reports.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Laporan Transaksi</span></a></li>
                            <li><a href="{{ route('admin.users.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Kelola Pengguna & Role</span></a></li>
                        @else
                            <li><a href="{{ route('home') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Beranda</span></a></li>
                            <li><a href="{{ route('menu.index') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Daftar Menu</span></a></li>
                            @auth
                                <li><a href="{{ route('order.history') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Riwayat Pesanan</span></a></li>
                            @endauth
                            <li><a href="{{ route('about') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Tentang Kami</span></a></li>
                            <li><a href="{{ route('contact') }}" class="group inline-flex items-center gap-1.5 hover:text-white transition"><i class="fa-solid fa-chevron-right text-[9px] text-[#e8503a] group-hover:translate-x-1 transition-transform"></i><span>Hubungi Kami</span></a></li>
                        @endif
                    </ul>
                </div>

                <!-- Col 3: Standar Kualitas & Higienitas (Universal) -->
                <div class="md:col-span-3">
                    <h4 class="text-[11px] font-extrabold text-white uppercase tracking-widest mb-3.5 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e8503a]"></span>
                        <span>Komitmen Kualitas</span>
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-emerald-500/15 text-emerald-400 group-hover:bg-emerald-500 group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-certificate"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">100% Halal & Higienis</span>
                        </li>
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-amber-500/15 text-amber-400 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-leaf"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">Bahan Segar Pilihan Harian</span>
                        </li>
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-sky-500/15 text-sky-400 group-hover:bg-sky-500 group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-bolt"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">Penyajian Cepat & Hangat</span>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Kontak & Operasional -->
                <div class="md:col-span-3">
                    <h4 class="text-[11px] font-extrabold text-white uppercase tracking-widest mb-3.5 flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#e8503a]"></span>
                        <span>Kontak & Operasional</span>
                    </h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-[#e8503a]/15 text-[#e8503a] group-hover:bg-[#e8503a] group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">Jl. Telang, Bangkalan</span>
                        </li>
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-[#e8503a]/15 text-[#e8503a] group-hover:bg-[#e8503a] group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">0881-6652-6243</span>
                        </li>
                        <li class="group flex items-center gap-2.5 hover:text-slate-200 transition">
                            <span class="w-6 h-6 rounded-lg bg-[#e8503a]/15 text-[#e8503a] group-hover:bg-[#e8503a] group-hover:text-white flex items-center justify-center text-[11px] transition-colors flex-shrink-0">
                                <i class="fa-solid fa-clock"></i>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform">Buka: 09:00 - 22:00 WIB</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-slate-800/80 mt-8 pt-5 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 gap-3">
                <p>&copy; 2026 <span class="text-slate-300 font-semibold">RasaKita</span>. Semua Hak Dilindungi.</p>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.04] border border-white/10 text-slate-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            Panel Administrator RasaKita
                        @elseif(auth()->check() && auth()->user()->role === 'kasir')
                            Panel Kasir RasaKita
                        @else
                            Layanan Pelanggan RasaKita
                        @endif
                    </span>
                </div>
            </div>
        </div>
    </footer>

    @if(!auth()->check() || !in_array(auth()->user()->role, ['admin', 'kasir']))
        <div id="cart-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 bg-white border border-emerald-200 rounded-2xl shadow-2xl p-4 flex items-center gap-3 max-w-sm pointer-events-none">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-check text-lg"></i>
            </div>
            <div class="flex-grow">
                <h5 class="text-xs font-bold text-slate-800">Berhasil Ditambahkan!</h5>
                <p id="toast-message" class="text-[11px] text-slate-500">Menu masuk ke keranjang pesanan.</p>
            </div>
            <a href="{{ route('cart.index') }}" class="btn-brand px-3 py-1.5 rounded-lg text-[11px] font-bold pointer-events-auto">Keranjang</a>
        </div>

        <script>
            function addToCart(menuId, menuName) {
                fetch("{{ route('cart.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ menu_id: menuId, quantity: 1 })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        const badge = document.getElementById('cart-badge');
                        if (badge) {
                            badge.innerText = data.cart_count;
                            badge.classList.remove('hidden');
                        }
                        const toast = document.getElementById('cart-toast');
                        document.getElementById('toast-message').innerText = menuName + " ditambahkan ke keranjang.";
                        toast.classList.remove('translate-y-24', 'opacity-0');
                        toast.classList.add('translate-y-0', 'opacity-100');
                        setTimeout(() => {
                            toast.classList.remove('translate-y-0', 'opacity-100');
                            toast.classList.add('translate-y-24', 'opacity-0');
                        }, 3000);
                    }
                })
                .catch(() => { window.location.href = "{{ route('menu.index') }}"; });
            }
        </script>
    @endif

    <!-- Script Dropdown Profil (Klik untuk Buka/Tutup) -->
    <script>
        function toggleUserDropdown(event) {
            event.stopPropagation();
            const menu = document.getElementById('user-dropdown-menu');
            const chevron = document.getElementById('user-dropdown-chevron');
            const btn = document.getElementById('user-dropdown-btn');
            if (!menu) return;

            const isHidden = menu.classList.toggle('hidden');
            if (chevron) {
                chevron.classList.toggle('rotate-180', !isHidden);
            }
            if (btn) {
                btn.classList.toggle('border-orange-400', !isHidden);
                btn.classList.toggle('ring-2', !isHidden);
                btn.classList.toggle('ring-orange-500/20', !isHidden);
            }
        }

        document.addEventListener('click', function (event) {
            const container = document.getElementById('user-dropdown-container');
            const menu = document.getElementById('user-dropdown-menu');
            const chevron = document.getElementById('user-dropdown-chevron');
            const btn = document.getElementById('user-dropdown-btn');

            if (container && menu && !container.contains(event.target)) {
                menu.classList.add('hidden');
                if (chevron) chevron.classList.remove('rotate-180');
                if (btn) btn.classList.remove('border-orange-400', 'ring-2', 'ring-orange-500/20');
            }
        });
    </script>

    <!-- Script Progress Bar & Prefetch Halaman Saat Hover -->
    <script>
        (function () {
            const prefetched = new Set();

            document.addEventListener('mouseover', function (e) {
                const link = e.target.closest('a');
                if (!link || !link.href || link.target || link.origin !== window.location.origin) return;
                if (link.href.includes('#') || link.href.includes('logout') || prefetched.has(link.href)) return;

                prefetched.add(link.href);
                const hint = document.createElement('link');
                hint.rel = 'prefetch';
                hint.href = link.href;
                document.head.appendChild(hint);
            }, { passive: true });

            document.addEventListener('click', function (e) {
                const link = e.target.closest('a');
                if (link && link.href && !link.target && link.origin === window.location.origin && !link.href.includes('#')) {
                    const loader = document.getElementById('top-loader');
                    if (loader) {
                        loader.style.opacity = '1';
                        loader.style.width = '75%';
                    }
                }
            });

            window.addEventListener('pageshow', function () {
                const loader = document.getElementById('top-loader');
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.width = '0';
                }
            });
        })();
    </script>

    <!-- Shared Menu Search Helpers -->
    <script>
        window.normalizeMenuKeyword = function (value) {
            return (value || '').trim().toLowerCase().replace(/\s+/g, ' ');
        };

        window.matchesMenuName = function (menuName, keyword) {
            const q = window.normalizeMenuKeyword(keyword);
            if (!q) return true;
            const name = window.normalizeMenuKeyword(menuName);
            return name.startsWith(q) || name.includes(' ' + q);
        };

        window.attachLiveFetchSearch = function (formId, inputId, containerId, delayMs = 180) {
            const form = document.getElementById(formId);
            const input = document.getElementById(inputId);
            if (!form || !input) return;

            let timer = null;
            let controller = null;

            const performFetch = () => {
                const container = document.getElementById(containerId);
                if (!container) return;

                if (controller) controller.abort();
                controller = new AbortController();

                const params = new URLSearchParams(new FormData(form));
                const url = form.action + (params.toString() ? '?' + params.toString() : '');

                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal,
                })
                .then(res => res.text())
                .then(html => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const fresh = doc.getElementById(containerId);
                    if (fresh) {
                        container.innerHTML = fresh.innerHTML;
                    }
                    history.replaceState(null, '', url);
                })
                .catch(err => {
                    if (err.name !== 'AbortError') {
                        console.error(err);
                    }
                });
            };

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(performFetch, delayMs);
            });

            form.querySelectorAll('select').forEach(sel => {
                sel.addEventListener('change', performFetch);
            });

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(timer);
                performFetch();
            });
        };
    </script>

    @stack('scripts')
</body>
</html>