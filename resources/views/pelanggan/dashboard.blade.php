@extends('layouts.app')

@section('title', 'RasaKita - Pesan Makanan Favoritmu dengan Mudah')

@section('content')

    <!-- HERO SECTION -->
    <section class="relative bg-gradient-to-r from-[#2a1b18] via-[#3d2722] to-[#1e1310] text-white py-12 lg:py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#e8503a_1px,transparent_1px)] [background-size:16px_16px]"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                
                <!-- Left Hero Text & Search Box -->
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        Pesan Makanan Favoritmu <br class="hidden sm:inline">
                        <span class="text-[#e8503a]">dengan Mudah!</span>
                    </h1>

                    <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl">
                        Resep terbaik dari hati.
                    </p>

                    <form action="{{ route('home') }}" method="GET" class="pt-2 max-w-xl">
                        <div class="relative flex items-center bg-white rounded-full p-1.5 shadow-2xl border border-slate-100">
                            <div class="pl-4 text-slate-400">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </div>
                            <input 
                                type="text" 
                                name="cari" 
                                value="{{ request('cari') }}" 
                                placeholder="Cari makanan, minuman, atau kategori..." 
                                class="w-full pl-3 pr-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none rounded-full"
                            >
                            <button type="submit" class="btn-brand px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold tracking-wide flex-shrink-0">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Hero Brand Logo Card -->
                <div class="lg:col-span-5 relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-md">
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10 bg-gradient-to-br from-[#35201b] via-[#261613] to-[#1a0f0c] w-full h-72 sm:h-80 flex flex-col items-center justify-center p-8 text-center group select-none">
                            <div class="absolute w-52 h-52 rounded-full bg-[#e8503a]/20 blur-3xl pointer-events-none"></div>
                            <div class="absolute inset-3 rounded-2xl border border-white/10 pointer-events-none"></div>

                            <!-- Wordmark Logo -->
                            <div class="relative z-10 flex flex-col items-center transform group-hover:scale-105 transition-transform duration-500">
                                <div class="text-5xl sm:text-6xl font-extrabold tracking-tight leading-none">
                                    <span class="text-white">Rasa</span><span class="text-[#e8503a]">Kita</span>
                                </div>

                                <div class="w-16 h-1 bg-[#e8503a] rounded-full my-4"></div>

                                <p class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] uppercase text-orange-100/80">
                                    Pusat Makanan &bull; Nikmati Rasanya
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CATEGORY FILTER PILLS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 sm:-mt-8 relative z-20">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3 sm:p-4 shadow-xl border border-slate-100/80">
            <div class="flex items-center gap-3 overflow-x-auto pb-1 scrollbar-none justify-start md:justify-center">
                
                <!-- Pill: Semua -->
                @php $isAllActive = empty($selectedCategory) || $selectedCategory === 'semua'; @endphp
                <a 
                    href="{{ route('home', ['cari' => request('cari')]) }}" 
                    class="flex flex-col items-center justify-center min-w-[76px] sm:min-w-[88px] py-2.5 px-3 rounded-2xl border text-center transition-all {{ $isAllActive ? 'bg-[#e8503a] border-[#e8503a] text-white shadow-md shadow-orange-500/25' : 'bg-white border-slate-200 text-slate-700 hover:border-orange-300' }}"
                >
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-1 text-base {{ $isAllActive ? 'bg-white/20 text-white' : 'text-[#e8503a] bg-orange-50' }}">
                        <i class="fa-solid fa-border-all"></i>
                    </div>
                    <span class="text-xs font-bold">Semua</span>
                </a>

                @foreach($categories as $cat)
                    @php
                        $isCatActive = $selectedCategory === $cat->slug;
                        $rawIcon = trim($cat->icon ?? '');
                        $iconClass = $rawIcon
                            ? (str_starts_with($rawIcon, 'fa-') && !str_contains($rawIcon, ' ') ? 'fa-solid ' . $rawIcon : $rawIcon)
                            : 'fa-solid fa-utensils';
                    @endphp
                    <a 
                        href="{{ route('home', ['kategori' => $cat->slug, 'cari' => request('cari')]) }}" 
                        class="flex flex-col items-center justify-center min-w-[76px] sm:min-w-[88px] py-2.5 px-3 rounded-2xl border text-center transition-all {{ $isCatActive ? 'bg-[#e8503a] border-[#e8503a] text-white shadow-md shadow-orange-500/25' : 'bg-white border-slate-200 text-slate-700 hover:border-orange-300' }}"
                    >
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center mb-1 text-base {{ $isCatActive ? 'bg-white/20 text-white' : 'text-[#e8503a] bg-orange-50' }}">
                            <i class="{{ $iconClass }}"></i>
                        </div>
                        <span class="text-xs font-bold">{{ $cat->name }}</span>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

    <!-- SECTION: MENU POPULER -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Menu Populer</h2>
                <p class="text-xs text-slate-500 mt-0.5">Paling sering dipesan oleh pelanggan RasaKita</p>
            </div>
            <a href="{{ route('menu.index') }}" class="text-xs sm:text-sm font-bold text-[#e8503a] hover:text-[#c2410c] flex items-center gap-1 transition">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5">
            @forelse($popularMenus as $menu)
                @php $stock = $menu->stock ?? 0; @endphp
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden group">
                    <div class="relative h-36 sm:h-40 overflow-hidden bg-slate-100">
                        <img 
                            src="{{ $menu->image }}" 
                            alt="{{ $menu->name }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 {{ $stock <= 0 ? 'grayscale opacity-70' : '' }}"
                            loading="lazy"
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';"
                        >
                        <span class="absolute top-2 left-2 bg-black/60 backdrop-blur-md text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">
                            {{ $menu->category->name }}
                        </span>
                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-sm {{ $stock <= 0 ? 'bg-rose-600 text-white' : ($stock <= 5 ? 'bg-amber-400 text-slate-900' : 'bg-black/60 text-white') }}">
                            {{ $stock <= 0 ? 'Habis' : 'Stok: ' . $stock }}
                        </span>
                    </div>

                    <div class="p-3.5 flex flex-col flex-grow justify-between space-y-2.5">
                        <div>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 line-clamp-1 group-hover:text-[#e8503a] transition-colors" title="{{ $menu->name }}">
                                {{ $menu->name }}
                            </h3>
                            <p class="text-sm font-extrabold text-[#e8503a] mt-1">
                                {{ $menu->formatted_price }}
                            </p>
                        </div>

                        @if($stock > 0)
                            <button 
                                type="button" 
                                onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}')"
                                class="w-full btn-brand py-2 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm active:scale-95"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah</span>
                            </button>
                        @else
                            <button 
                                type="button" 
                                disabled
                                class="w-full py-2 px-3 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold flex items-center justify-center gap-1.5 cursor-not-allowed"
                            >
                                <i class="fa-solid fa-ban text-[10px]"></i>
                                <span>Stok Habis</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-400 text-xs">
                    Belum ada menu populer yang tersedia.
                </div>
            @endforelse
        </div>
    </section>

    <!-- SECTION: DAFTAR MENU FILTERED -->
    @if(request('kategori') || request('cari'))
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Hasil Pencarian: 
                    <span class="text-[#e8503a]">
                        {{ request('cari') ? '"' . request('cari') . '"' : (ucfirst(request('kategori')) ?? 'Semua') }}
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ditemukan {{ $allMenus->count() }} menu pilihan</p>
            </div>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#e8503a]">Reset Filter</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5">
            @forelse($allMenus as $menu)
                @php $stock = $menu->stock ?? 0; @endphp
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col overflow-hidden group">
                    <div class="relative h-36 sm:h-40 overflow-hidden bg-slate-100">
                        <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform {{ $stock <= 0 ? 'grayscale opacity-70' : '' }}" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';">
                        <span class="absolute top-2 left-2 bg-black/60 text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">
                            {{ $menu->category->name }}
                        </span>
                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-sm {{ $stock <= 0 ? 'bg-rose-600 text-white' : ($stock <= 5 ? 'bg-amber-400 text-slate-900' : 'bg-black/60 text-white') }}">
                            {{ $stock <= 0 ? 'Habis' : 'Stok: ' . $stock }}
                        </span>
                    </div>
                    <div class="p-3.5 flex flex-col flex-grow justify-between space-y-2.5">
                        <div>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 line-clamp-1">{{ $menu->name }}</h3>
                            <p class="text-sm font-extrabold text-[#e8503a] mt-1">{{ $menu->formatted_price }}</p>
                        </div>
                        @if($stock > 0)
                            <button 
                                type="button" 
                                onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}')"
                                class="w-full btn-brand py-2 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm active:scale-95"
                            >
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah</span>
                            </button>
                        @else
                            <button 
                                type="button" 
                                disabled
                                class="w-full py-2 px-3 rounded-xl bg-slate-100 text-slate-400 text-xs font-bold flex items-center justify-center gap-1.5 cursor-not-allowed"
                            >
                                <i class="fa-solid fa-ban text-[10px]"></i>
                                <span>Stok Habis</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                    <i class="fa-solid fa-utensils text-4xl text-slate-300 mb-3"></i>
                    <p class="text-sm font-bold text-slate-700">Menu tidak ditemukan</p>
                    <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
                </div>
            @endforelse
        </div>
    </section>
    @endif

    <!-- SECTION: 4 FEATURES VALUE PROPOSITION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="bg-gradient-to-r from-orange-50/60 via-white to-orange-50/60 rounded-3xl p-6 sm:p-8 border border-orange-100/70 shadow-sm">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                
                <div class="flex flex-col items-center space-y-2 group">
                    <div class="w-14 h-14 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl shadow-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-800">Penyajian Cepat & Hangat</h4>
                    <p class="text-[11px] text-slate-500">Pesanan sampai tepat waktu & hangat</p>
                </div>

                <div class="flex flex-col items-center space-y-2 group">
                    <div class="w-14 h-14 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl shadow-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-800">Makanan Terjamin</h4>
                    <p class="text-[11px] text-slate-500">Fresh, bersih dan berkualitas higienis</p>
                </div>

                <div class="flex flex-col items-center space-y-2 group">
                    <div class="w-14 h-14 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl shadow-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-800">Pembayaran Mudah</h4>
                    <p class="text-[11px] text-slate-500">Banyak metode (QRIS, Bank, Tunai)</p>
                </div>

                <div class="flex flex-col items-center space-y-2 group">
                    <div class="w-14 h-14 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl shadow-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-800">CS 24 Jam</h4>
                    <p class="text-[11px] text-slate-500">Siap membantu kelancaran pesanan</p>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION: TENTANG KAMI TEASER -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Left Logo: Brand RasaKita -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl overflow-hidden shadow-md border border-[#ffdcd6] bg-gradient-to-br from-[#fff1ee] via-white to-[#ffe4de] w-full h-64 sm:h-72 flex flex-col items-center justify-center p-6 text-center group select-none relative">
                        <div class="absolute w-44 h-44 rounded-full bg-[#e8503a]/10 blur-2xl pointer-events-none"></div>
                        <div class="relative z-10 flex flex-col items-center transform group-hover:scale-105 transition-transform duration-500">
                            <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center border border-orange-200/70 shadow-sm mb-3">
                                <i class="fa-solid fa-kitchen-set text-3xl text-[#e8503a]"></i>
                            </div>
                            <div class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-none">
                                <span class="text-slate-900">Rasa</span><span class="text-[#e8503a]">Kita</span>
                            </div>
                            <div class="w-12 h-1 bg-[#e8503a] rounded-full my-3"></div>
                            <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-slate-500">
                                Pusat Makanan &bull; Nikmati Rasanya
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <div class="inline-block px-3 py-1 rounded-full bg-orange-100 text-[#e8503a] text-[11px] font-bold uppercase tracking-wider">
                        Tentang Kami
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug">
                        Rasa Terbaik untuk Setiap Momen
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        RasaKita hadir untuk memberikan pengalaman memesan makanan yang mudah, cepat, dan terpercaya. Kami menyajikan berbagai menu pilihan dengan cita rasa lezat yang selalu fresh setiap hari dari dapur para koki berpengalaman kami.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="btn-brand inline-flex items-center gap-2 px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold tracking-wide shadow-sm">
                            <span>Pelajari Lebih Lanjut</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection