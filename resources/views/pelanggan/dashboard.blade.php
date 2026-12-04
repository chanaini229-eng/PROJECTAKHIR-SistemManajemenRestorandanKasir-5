@extends('layouts.app')

@section('title', 'RasaKita - Pesan Makanan Favoritmu dengan Mudah')

@push('styles')
<style>
    .hero-logo-3d-scene {
        perspective: 1200px;
    }
    .hero-logo-3d-card {
        position: relative;
        width: 100%;
        transform-style: preserve-3d;
        animation: rasakitaSpin3D 9s linear infinite;
        will-change: transform;
    }
    .hero-logo-3d-face {
        position: absolute;
        inset: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        transform-style: preserve-3d;
    }
    .hero-logo-3d-back {
        transform: rotateY(180deg);
    }
    .hero-logo-3d-depth {
        transform: translateZ(36px);
    }
    @keyframes rasakitaSpin3D {
        0%   { transform: rotateX(7deg) rotateY(0deg) translateY(0px); }
        25%  { transform: rotateX(2deg) rotateY(90deg) translateY(-6px); }
        50%  { transform: rotateX(-6deg) rotateY(180deg) translateY(0px); }
        75%  { transform: rotateX(2deg) rotateY(270deg) translateY(-6px); }
        100% { transform: rotateX(7deg) rotateY(360deg) translateY(0px); }
    }
</style>
@endpush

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

                    <form id="dashboardSearchForm" action="{{ route('home') }}" method="GET" onsubmit="event.preventDefault(); filterDashboardMenus(true);" class="pt-2 max-w-xl">
                        <input type="hidden" name="kategori" id="heroCategoryInput" value="{{ (!empty($selectedCategory) && $selectedCategory !== 'semua') ? $selectedCategory : '' }}">
                        <div class="relative flex items-center bg-white rounded-full p-1.5 shadow-2xl border border-slate-100">
                            <div class="pl-4 text-slate-400">
                                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                            </div>
                            <input 
                                type="text" 
                                id="heroSearchInput"
                                name="cari" 
                                value="{{ request('cari') }}" 
                                oninput="filterDashboardMenus(false)"
                                autocomplete="off"
                                placeholder="Cari nama makanan atau minuman..." 
                                class="w-full pl-3 pr-2 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 bg-transparent focus:outline-none rounded-full"
                            >
                            <button 
                                type="button" 
                                id="clearHeroSearchBtn" 
                                onclick="clearDashboardSearch()" 
                                title="Hapus pencarian"
                                class="{{ request('cari') ? '' : 'hidden' }} mr-1.5 w-7 h-7 rounded-full text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition flex-shrink-0 cursor-pointer"
                            >
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                            <button type="submit" class="btn-brand px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold tracking-wide flex-shrink-0 cursor-pointer">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Hero Brand Logo Card (3D Rotating) -->
                <div class="lg:col-span-5 relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-md hero-logo-3d-scene">
                        <div class="hero-logo-3d-card h-72 sm:h-80 select-none">
                            <!-- Sisi Depan -->
                            <div class="hero-logo-3d-face rounded-3xl overflow-hidden shadow-2xl border-4 border-white/15 bg-gradient-to-br from-[#35201b] via-[#261613] to-[#1a0f0c] flex flex-col items-center justify-center p-8 text-center">
                                <div class="absolute w-52 h-52 rounded-full bg-[#e8503a]/25 blur-3xl pointer-events-none"></div>
                                <div class="absolute inset-3 rounded-2xl border border-white/10 pointer-events-none"></div>

                                <div class="relative z-10 flex flex-col items-center hero-logo-3d-depth">
                                    <div class="text-5xl sm:text-6xl font-extrabold tracking-tight leading-none drop-shadow-lg">
                                        <span class="text-white">Rasa</span><span class="text-[#e8503a]">Kita</span>
                                    </div>

                                    <div class="w-16 h-1 bg-[#e8503a] rounded-full my-4 shadow-md"></div>

                                    <p class="text-[11px] sm:text-xs font-semibold tracking-[0.22em] uppercase text-orange-100/80">
                                        Pusat Makanan &bull; Nikmati Rasanya
                                    </p>
                                </div>
                            </div>

                            <!-- Sisi Belakang -->
                            <div class="hero-logo-3d-face hero-logo-3d-back rounded-3xl overflow-hidden shadow-2xl border-4 border-white/15 bg-gradient-to-br from-[#2b1915] via-[#1f120f] to-[#160c0a] flex flex-col items-center justify-center p-8 text-center">
                                <div class="absolute w-52 h-52 rounded-full bg-[#e8503a]/25 blur-3xl pointer-events-none"></div>
                                <div class="absolute inset-3 rounded-2xl border border-white/10 pointer-events-none"></div>

                                <div class="relative z-10 flex flex-col items-center hero-logo-3d-depth">
                                    <div class="w-16 h-16 rounded-2xl bg-[#e8503a]/15 border border-[#e8503a]/40 flex items-center justify-center mb-3 shadow-lg">
                                        <i class="fa-solid fa-kitchen-set text-3xl text-[#e8503a]"></i>
                                    </div>
                                    <div class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-none">
                                        <span class="text-white">Rasa</span><span class="text-[#e8503a]">Kita</span>
                                    </div>
                                    <div class="w-12 h-1 bg-[#e8503a] rounded-full my-3"></div>
                                    <p class="text-[11px] sm:text-xs font-semibold tracking-[0.2em] uppercase text-orange-100/80">
                                        Resep Terbaik Dari Hati
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    @php
        $activeCat = ($selectedCategory && $selectedCategory !== 'semua') ? $selectedCategory : 'semua';
        $trimmedSearch = trim((string) preg_replace('/\s+/', ' ', mb_strtolower((string) ($search ?? ''))));
        $isFiltering = ($activeCat !== 'semua') || ($trimmedSearch !== '');
        $initialMatchCount = 0;
    @endphp

    <!-- CATEGORY FILTER PILLS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 sm:-mt-8 relative z-20">
        <div class="bg-white rounded-2xl sm:rounded-3xl p-3 sm:p-4 shadow-xl border border-slate-100/80">
            <div class="flex items-center gap-3 overflow-x-auto pb-1 scrollbar-none justify-start md:justify-center">
                
                <!-- Pill: Semua -->
                @php $isAllActive = $activeCat === 'semua'; @endphp
                <a 
                    href="{{ route('home', ['cari' => request('cari')]) }}" 
                    data-cat-pill="semua"
                    onclick="event.preventDefault(); selectDashboardCategory('semua');"
                    class="dashboard-cat-pill flex flex-col items-center justify-center min-w-[76px] sm:min-w-[88px] py-2.5 px-3 rounded-2xl border text-center transition-all cursor-pointer {{ $isAllActive ? 'bg-[#e8503a] border-[#e8503a] text-white shadow-md shadow-orange-500/25' : 'bg-white border-slate-200 text-slate-700 hover:border-orange-300' }}"
                >
                    <div class="dashboard-cat-icon w-9 h-9 rounded-xl flex items-center justify-center mb-1 text-base {{ $isAllActive ? 'bg-white/20 text-white' : 'text-[#e8503a] bg-orange-50' }}">
                        <i class="fa-solid fa-border-all"></i>
                    </div>
                    <span class="text-xs font-bold">Semua</span>
                </a>

                @foreach($categories as $cat)
                    @php
                        $isCatActive = $activeCat === $cat->slug;
                        $rawIcon = trim($cat->icon ?? '');
                        $iconClass = $rawIcon
                            ? (str_starts_with($rawIcon, 'fa-') && !str_contains($rawIcon, ' ') ? 'fa-solid ' . $rawIcon : $rawIcon)
                            : 'fa-solid fa-utensils';
                    @endphp
                    <a 
                        href="{{ route('home', ['kategori' => $cat->slug, 'cari' => request('cari')]) }}" 
                        data-cat-pill="{{ $cat->slug }}"
                        data-cat-label="{{ $cat->name }}"
                        onclick="event.preventDefault(); selectDashboardCategory('{{ $cat->slug }}');"
                        class="dashboard-cat-pill flex flex-col items-center justify-center min-w-[76px] sm:min-w-[88px] py-2.5 px-3 rounded-2xl border text-center transition-all cursor-pointer {{ $isCatActive ? 'bg-[#e8503a] border-[#e8503a] text-white shadow-md shadow-orange-500/25' : 'bg-white border-slate-200 text-slate-700 hover:border-orange-300' }}"
                    >
                        <div class="dashboard-cat-icon w-9 h-9 rounded-xl flex items-center justify-center mb-1 text-base {{ $isCatActive ? 'bg-white/20 text-white' : 'text-[#e8503a] bg-orange-50' }}">
                            <i class="{{ $iconClass }}"></i>
                        </div>
                        <span class="text-xs font-bold">{{ $cat->name }}</span>
                    </a>
                @endforeach

            </div>
        </div>
    </section>

    <!-- SECTION: MENU POPULER (Sembunyi saat user sedang mencari / filter kategori) -->
    <section id="popularMenusSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 {{ $isFiltering ? 'hidden' : '' }}">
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

    <!-- SECTION: DAFTAR MENU FILTERED (Live Search & Filter Kategori) -->
    <section id="searchResultsSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 {{ $isFiltering ? '' : 'hidden' }}">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    <span id="searchHeadingPrefix">{{ $trimmedSearch !== '' ? 'Hasil Pencarian:' : 'Menu Kategori:' }}</span>
                    <span id="searchHeadingTerm" class="text-[#e8503a]">
                        {{ $trimmedSearch !== '' ? '"' . $search . '"' : (ucfirst($activeCat)) }}
                    </span>
                </h2>
                <p id="searchResultCountText" class="text-xs text-slate-500 mt-0.5">Ditemukan {{ $allMenus->count() }} menu pilihan</p>
            </div>
            <button type="button" onclick="resetDashboardFilters()" class="text-xs font-semibold text-slate-500 hover:text-[#e8503a] cursor-pointer">
                Reset Filter
            </button>
        </div>

        <div id="searchResultsGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5">
            @foreach($allMenus as $menu)
                @php
                    $stock = $menu->stock ?? 0;
                    $lowerName = mb_strtolower($menu->name);
                    $catSlug = $menu->category->slug ?? '';
                    $catMatches = $activeCat === 'semua' || $catSlug === $activeCat;
                    $nameMatches = $trimmedSearch === '' || str_starts_with($lowerName, $trimmedSearch) || str_contains($lowerName, ' ' . $trimmedSearch);
                    $isCardMatch = $catMatches && $nameMatches;
                    if ($isCardMatch) {
                        $initialMatchCount++;
                    }
                @endphp
                <div 
                    data-menu-name="{{ $lowerName }}"
                    data-menu-category="{{ $catSlug }}"
                    class="dashboard-menu-card bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all flex flex-col overflow-hidden group {{ $isCardMatch ? '' : 'hidden' }}"
                >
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
                            <h3 class="text-xs sm:text-sm font-bold text-slate-800 line-clamp-1" title="{{ $menu->name }}">{{ $menu->name }}</h3>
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
            @endforeach

            <div id="emptyDashboardSearch" class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200 {{ ($isFiltering && $initialMatchCount === 0) ? '' : 'hidden' }}">
                <i class="fa-solid fa-utensils text-4xl text-slate-300 mb-3"></i>
                <p class="text-sm font-bold text-slate-700">Menu tidak ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau pilih kategori berbeda.</p>
            </div>
        </div>
    </section>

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
                    @include('partials.brand-logo-card', ['frameClass' => 'rounded-2xl shadow-md h-64 sm:h-72'])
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

@push('scripts')
<script>
    let activeDashboardCategory = @json($activeCat);

    function selectDashboardCategory(slug) {
        activeDashboardCategory = slug || 'semua';

        const hiddenCat = document.getElementById('heroCategoryInput');
        if (hiddenCat) {
            hiddenCat.value = activeDashboardCategory === 'semua' ? '' : activeDashboardCategory;
        }

        document.querySelectorAll('.dashboard-cat-pill').forEach(pill => {
            const isSelected = pill.dataset.catPill === activeDashboardCategory;
            const iconBox = pill.querySelector('.dashboard-cat-icon');

            pill.classList.toggle('bg-[#e8503a]', isSelected);
            pill.classList.toggle('border-[#e8503a]', isSelected);
            pill.classList.toggle('text-white', isSelected);
            pill.classList.toggle('shadow-md', isSelected);
            pill.classList.toggle('shadow-orange-500/25', isSelected);

            pill.classList.toggle('bg-white', !isSelected);
            pill.classList.toggle('border-slate-200', !isSelected);
            pill.classList.toggle('text-slate-700', !isSelected);
            pill.classList.toggle('hover:border-orange-300', !isSelected);

            if (iconBox) {
                iconBox.classList.toggle('bg-white/20', isSelected);
                iconBox.classList.toggle('text-white', isSelected);
                iconBox.classList.toggle('text-[#e8503a]', !isSelected);
                iconBox.classList.toggle('bg-orange-50', !isSelected);
            }
        });

        filterDashboardMenus(false);
    }

    function filterDashboardMenus(scrollToResults = false) {
        const input = document.getElementById('heroSearchInput');
        const clearBtn = document.getElementById('clearHeroSearchBtn');
        const popularSection = document.getElementById('popularMenusSection');
        const resultsSection = document.getElementById('searchResultsSection');
        const grid = document.getElementById('searchResultsGrid');
        const headingPrefix = document.getElementById('searchHeadingPrefix');
        const headingTerm = document.getElementById('searchHeadingTerm');
        const countText = document.getElementById('searchResultCountText');
        const emptyState = document.getElementById('emptyDashboardSearch');

        const rawValue = input ? input.value : '';
        const keyword = window.normalizeMenuKeyword(rawValue);
        const isFiltering = keyword !== '' || activeDashboardCategory !== 'semua';

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', rawValue.trim() === '');
        }

        if (popularSection) {
            popularSection.classList.toggle('hidden', isFiltering);
        }
        if (resultsSection) {
            resultsSection.classList.toggle('hidden', !isFiltering);
        }

        if (grid) {
            const cards = Array.from(grid.querySelectorAll('.dashboard-menu-card'));
            const matched = [];

            cards.forEach(card => {
                const name = card.dataset.menuName || '';
                const cat = card.dataset.menuCategory || '';
                const catOk = activeDashboardCategory === 'semua' || cat === activeDashboardCategory;
                const nameOk = window.matchesMenuName(name, keyword);

                if (catOk && nameOk) {
                    card.classList.remove('hidden');
                    const rank = keyword && name.startsWith(keyword) ? 0 : 1;
                    matched.push({ card, rank, name });
                } else {
                    card.classList.add('hidden');
                }
            });

            // Prioritize menus starting with the typed letters before secondary-word matches
            matched.sort((a, b) => a.rank - b.rank || a.name.localeCompare(b.name));
            matched.forEach(item => grid.insertBefore(item.card, emptyState));

            if (countText) {
                countText.textContent = 'Ditemukan ' + matched.length + ' menu pilihan';
            }
            if (emptyState) {
                emptyState.classList.toggle('hidden', !isFiltering || matched.length > 0);
            }
        }

        if (headingPrefix) {
            headingPrefix.textContent = rawValue.trim() !== '' ? 'Hasil Pencarian:' : 'Menu Kategori:';
        }
        if (headingTerm) {
            if (rawValue.trim() !== '') {
                headingTerm.textContent = '"' + rawValue.trim() + '"';
            } else {
                const activePill = document.querySelector(`.dashboard-cat-pill[data-cat-pill="${activeDashboardCategory}"]`);
                headingTerm.textContent = activePill?.dataset.catLabel || activeDashboardCategory;
            }
        }

        const params = new URLSearchParams();
        if (activeDashboardCategory !== 'semua') params.set('kategori', activeDashboardCategory);
        if (rawValue.trim() !== '') params.set('cari', rawValue.trim());
        const nextUrl = "{{ route('home') }}" + (params.toString() ? '?' + params.toString() : '');
        history.replaceState(null, '', nextUrl);

        if (scrollToResults && resultsSection && !resultsSection.classList.contains('hidden')) {
            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function clearDashboardSearch() {
        const input = document.getElementById('heroSearchInput');
        if (input) {
            input.value = '';
            input.focus();
        }
        filterDashboardMenus(false);
    }

    function resetDashboardFilters() {
        const input = document.getElementById('heroSearchInput');
        if (input) input.value = '';
        selectDashboardCategory('semua');
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.normalizeMenuKeyword(document.getElementById('heroSearchInput')?.value || '') !== '' || activeDashboardCategory !== 'semua') {
            filterDashboardMenus(false);
        }
    });
</script>
@endpush
@endsection