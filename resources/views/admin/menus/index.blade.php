@extends('layouts.app')
@section('title', 'Kelola Menu & Kategori - Admin RasaKita')

@section('content')
@php
    $menuItems = method_exists($menus, 'items') ? collect($menus->items()) : collect($menus);
    $totalMenusCount = method_exists($menus, 'total') ? $menus->total() : $menuItems->count();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Menu & Kategori</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola daftar menu makanan, minuman, stok, serta kategori pilihan yang tampil di beranda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Tombol Tambah Menu (Tampil saat tab Daftar Menu) -->
            <a 
                id="headerActionMenu"
                href="{{ route('admin.menus.create') }}" 
                class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-sm {{ request('tab') === 'kategori' ? 'hidden' : '' }}"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Menu Baru</span>
            </a>

            <!-- Tombol Tambah Kategori (Tampil di posisi yang sama saat tab Kelola Kategori) -->
            <button 
                type="button" 
                id="headerActionKategori"
                onclick="openAddCategoryModal()" 
                class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-sm cursor-pointer {{ request('tab') === 'kategori' ? '' : 'hidden' }}"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex items-center gap-2 border-b border-slate-200 mb-6">
        <button 
            type="button" 
            id="tabBtnMenu" 
            onclick="switchTab('menu')" 
            class="px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a] cursor-pointer"
        >
            <i class="fa-solid fa-utensils"></i>
            <span>Daftar Menu ({{ $totalMenusCount }})</span>
        </button>
        <button 
            type="button" 
            id="tabBtnKategori" 
            onclick="switchTab('kategori')" 
            class="px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800 cursor-pointer"
        >
            <i class="fa-solid fa-tags"></i>
            <span>Kelola Kategori ({{ $categories->count() }})</span>
        </button>
    </div>

    <!-- TAB CONTENT 1: DAFTAR MENU -->
    <div id="tabContentMenu" class="space-y-6">
        <!-- Filter Kategori & Live Search Bar (Tanpa Refresh) -->
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none flex-1">
                <button 
                    type="button"
                    data-menu-cat="semua"
                    onclick="setMenuCategoryFilter('semua')"
                    class="menu-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer {{ empty(request('kategori')) || request('kategori') === 'semua' ? 'bg-[#e8503a] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                >
                    Semua ({{ $totalMenusCount }})
                </button>
                @foreach($categories as $cat)
                    <button 
                        type="button"
                        data-menu-cat="{{ $cat->slug }}"
                        onclick="setMenuCategoryFilter('{{ $cat->slug }}')"
                        class="menu-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-1.5 cursor-pointer {{ request('kategori') === $cat->slug ? 'bg-[#e8503a] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                    >
                        <i class="fa-solid {{ $cat->icon ?: 'fa-utensils' }} text-[10px]"></i>
                        <span>{{ $cat->name }} ({{ $cat->menus_count }})</span>
                    </button>
                @endforeach
            </div>

            <form onsubmit="event.preventDefault(); filterMenus();" class="flex items-center gap-2">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input 
                        type="text" 
                        id="searchMenuInput"
                        value="{{ request('cari') }}" 
                        oninput="filterMenus()"
                        placeholder="Cari menu..." 
                        class="pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500"
                    >
                </div>
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition cursor-pointer">
                    Cari
                </button>
                <button 
                    type="button" 
                    id="resetMenuFilterBtn" 
                    onclick="resetMenuFilters()" 
                    class="{{ (request('cari') || (request('kategori') && request('kategori') !== 'semua')) ? '' : 'hidden' }} text-xs text-slate-400 hover:text-[#e8503a] font-semibold cursor-pointer"
                >
                    Reset
                </button>
            </form>
        </div>

        <!-- Menu Cards Grid -->
        <div id="menuGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
            @forelse($menuItems as $menu)
                @php
                    $isInCart = in_array((int) $menu->id, $inCartMenuIds ?? [], true);
                    $stock = $menu->stock ?? 0;
                    $catSlug = $menu->category->slug ?? 'umum';
                    $searchIndex = strtolower($menu->name . ' ' . ($menu->description ?? '') . ' ' . ($menu->category->name ?? ''));
                @endphp
                <div 
                    data-menu-search="{{ $searchIndex }}"
                    data-menu-category="{{ $catSlug }}"
                    class="menu-card bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow"
                >
                    <div class="relative h-40 bg-slate-100">
                        <img 
                            src="{{ $menu->image }}" 
                            alt="{{ $menu->name }}" 
                            class="w-full h-full object-cover" 
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';"
                        >
                        <span class="absolute top-2.5 left-2.5 bg-black/60 backdrop-blur-md text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $menu->category->name ?? 'Umum' }}
                        </span>

                        <!-- Tombol Bintang Langsung untuk Menu Favorit -->
                        <form action="{{ route('admin.menus.favorite', $menu->id) }}" method="POST" class="absolute top-2 right-2">
                            @csrf
                            @method('PATCH')
                            <button 
                                type="submit" 
                                title="{{ $menu->is_popular ? 'Hapus dari Menu Favorit' : 'Jadikan Menu Favorit' }}"
                                class="w-8 h-8 rounded-full flex items-center justify-center shadow-md transition transform hover:scale-110 cursor-pointer {{ $menu->is_popular ? 'bg-amber-400 text-white' : 'bg-white/90 text-slate-400 hover:text-amber-500' }}"
                            >
                                <i class="{{ $menu->is_popular ? 'fa-solid' : 'fa-regular' }} fa-star text-xs"></i>
                            </button>
                        </form>

                        @if($menu->is_popular)
                            <span class="absolute bottom-2 left-2.5 bg-amber-500/95 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                ★ Favorit
                            </span>
                        @endif

                        <span class="absolute bottom-2 right-2.5 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-sm {{ $stock <= 0 ? 'bg-rose-600 text-white' : ($stock <= 5 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-500/95 text-white') }}">
                            {{ $stock <= 0 ? 'Stok Habis' : 'Stok: ' . $stock }}
                        </span>
                    </div>

                    <div class="p-4 flex flex-col flex-grow justify-between space-y-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 line-clamp-1" title="{{ $menu->name }}">{{ $menu->name }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">{{ $menu->description }}</p>
                        </div>

                        <div class="space-y-2">
                            <p class="text-base font-extrabold text-[#e8503a]">{{ $menu->formatted_price }}</p>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                <a href="{{ route('admin.menus.edit', $menu->id) }}" class="py-2 px-3 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold text-center transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                </a>

                                @if($isInCart)
                                    <button 
                                        type="button" 
                                        onclick="alert('Menu &quot;{{ addslashes($menu->name) }}&quot; tidak dapat dihapus karena masih berada di keranjang pelanggan!')" 
                                        class="w-full py-2 px-2 rounded-xl bg-slate-100 text-slate-400 text-[11px] font-bold cursor-not-allowed flex items-center justify-center gap-1"
                                        title="Menu masih ada di keranjang pelanggan"
                                    >
                                        <i class="fa-solid fa-lock"></i>
                                        <span>Di Keranjang</span>
                                    </button>
                                @else
                                    <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                            <i class="fa-solid fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400">
                    <i class="fa-solid fa-utensils text-4xl mb-3 text-slate-300"></i>
                    <p class="font-semibold text-slate-600">Tidak ada menu yang ditemukan.</p>
                </div>
            @endforelse

            <!-- State Kosong saat Hasil Live Search / Filter Menu Tidak Ditemukan -->
            <div id="emptyMenuSearch" class="hidden col-span-full bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400">
                <i class="fa-solid fa-utensils text-4xl mb-3 text-slate-300"></i>
                <p class="font-semibold text-slate-600">Tidak ada menu yang ditemukan.</p>
            </div>
        </div>

        @if(method_exists($menus, 'links'))
            <div class="mt-8">{{ $menus->links() }}</div>
        @endif
    </div>

    <!-- TAB CONTENT 2: KELOLA KATEGORI -->
    <div id="tabContentKategori" class="hidden space-y-6">
        <!-- Filter & Search Bar Kategori -->
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none flex-1">
                <button 
                    type="button" 
                    data-cat-filter="semua"
                    onclick="setCategoryStatusFilter('semua')" 
                    class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap bg-[#e8503a] text-white shadow-xs cursor-pointer"
                >
                    Semua ({{ $categories->count() }})
                </button>
                <button 
                    type="button" 
                    data-cat-filter="tersedia"
                    onclick="setCategoryStatusFilter('tersedia')" 
                    class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer"
                >
                    Tersedia ({{ $categories->where('menus_count', '>', 0)->count() }})
                </button>
                <button 
                    type="button" 
                    data-cat-filter="kosong"
                    onclick="setCategoryStatusFilter('kosong')" 
                    class="cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer"
                >
                    Belum Tersedia ({{ $categories->where('menus_count', 0)->count() }})
                </button>
            </div>

            <form onsubmit="event.preventDefault(); filterCategories();" class="flex items-center gap-2">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input 
                        type="text" 
                        id="searchCategoryInput" 
                        oninput="filterCategories()" 
                        placeholder="Cari kategori..." 
                        class="pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500"
                    >
                </div>
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition cursor-pointer">
                    Cari
                </button>
                <button type="button" id="resetCategoryFilterBtn" onclick="resetCategoryFilters()" class="hidden text-xs text-slate-400 hover:text-[#e8503a] font-semibold cursor-pointer">
                    Reset
                </button>
            </form>
        </div>

        <!-- Category Cards Grid -->
        <div id="categoryGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($categories as $category)
                <div 
                    data-cat-name="{{ strtolower($category->name) }}" 
                    data-cat-status="{{ $category->menus_count > 0 ? 'tersedia' : 'kosong' }}"
                    class="category-card bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md hover:border-orange-200/80 transition-all flex flex-col justify-between space-y-4 group"
                >
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#fff1ee] to-orange-100/70 text-[#e8503a] flex items-center justify-center text-xl shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid {{ $category->icon ?: 'fa-utensils' }}"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-base font-extrabold text-slate-800 truncate">{{ $category->name }}</h3>
                                @if($category->menus_count > 0)
                                    <p class="text-[11px] font-semibold text-emerald-600 flex items-center gap-1.5 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </p>
                                @else
                                    <p class="text-[11px] font-semibold text-slate-400 flex items-center gap-1.5 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                        Belum Tersedia
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                        <button 
                            type="button"
                            onclick="switchTab('menu'); setMenuCategoryFilter('{{ $category->slug }}');" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#fff1ee] text-slate-700 hover:text-[#e8503a] font-bold text-[11px] transition cursor-pointer"
                            title="Lihat daftar menu di kategori {{ $category->name }}"
                        >
                            <i class="fa-solid fa-utensils text-[10px]"></i>
                            <span>{{ $category->menus_count }} Menu</span>
                        </button>

                        <div class="flex items-center gap-1.5">
                            <button 
                                type="button" 
                                onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->icon) }}')" 
                                class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-bold transition flex items-center gap-1 cursor-pointer"
                                title="Edit Kategori"
                            >
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span>Edit</span>
                            </button>

                            @if($category->menus_count === 0)
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori &quot;{{ addslashes($category->name) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition cursor-pointer" title="Hapus Kategori">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @else
                                <button 
                                    type="button" 
                                    onclick="alert('Kategori &quot;{{ addslashes($category->name) }}&quot; masih digunakan oleh {{ $category->menus_count }} menu. Hapus atau pindahkan menu terlebih dahulu sebelum menghapus kategori ini.')" 
                                    class="p-1.5 rounded-xl bg-slate-50 text-slate-300 cursor-not-allowed text-xs font-semibold"
                                    title="Tidak dapat dihapus karena masih ada menu"
                                >
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400">
                    <i class="fa-solid fa-tags text-4xl mb-3 text-slate-300"></i>
                    <p class="font-semibold text-slate-600">Belum ada kategori menu.</p>
                </div>
            @endforelse

            <!-- State Kosong saat Hasil Pencarian Kategori Tidak Ditemukan -->
            <div id="emptyCategorySearch" class="hidden col-span-full bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-400">
                <i class="fa-solid fa-tags text-4xl mb-3 text-slate-300"></i>
                <p class="font-semibold text-slate-600">Tidak ada kategori yang ditemukan.</p>
            </div>
        </div>
    </div>

</div>

<!-- Modal Tambah Kategori -->
<div id="addCategoryModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-base">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tambah Kategori Baru</h3>
            </div>
            <button type="button" onclick="closeAddCategoryModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-orange-500 font-medium" placeholder="Contoh: Dessert, Kopi, Seafood...">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Ikon</label>
                <input type="hidden" name="icon" id="addIconInput" value="fa-utensils">
                <div class="grid grid-cols-6 gap-2 p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                    @foreach(['fa-drumstick-bite', 'fa-bowl-rice', 'fa-bowl-food', 'fa-mug-hot', 'fa-glass-water', 'fa-cookie-bite', 'fa-ice-cream', 'fa-burger', 'fa-pizza-slice', 'fa-fish', 'fa-leaf', 'fa-utensils'] as $ic)
                        <button type="button" data-icon="{{ $ic }}" onclick="selectAddIcon('{{ $ic }}')" class="add-icon-btn p-2.5 rounded-xl bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm transition cursor-pointer">
                            <i class="fa-solid {{ $ic }}"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="submit" class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm cursor-pointer">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-base">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Edit Kategori Menu</h3>
            </div>
            <button type="button" onclick="closeEditCategoryModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="editCategoryName" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:border-orange-500 font-medium">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Ikon</label>
                <input type="hidden" name="icon" id="editIconInput" value="fa-utensils">
                <div class="grid grid-cols-6 gap-2 p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                    @foreach(['fa-drumstick-bite', 'fa-bowl-rice', 'fa-bowl-food', 'fa-mug-hot', 'fa-glass-water', 'fa-cookie-bite', 'fa-ice-cream', 'fa-burger', 'fa-pizza-slice', 'fa-fish', 'fa-leaf', 'fa-utensils'] as $ic)
                        <button type="button" data-icon="{{ $ic }}" onclick="selectEditIcon('{{ $ic }}')" class="edit-icon-btn p-2.5 rounded-xl bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm transition cursor-pointer">
                            <i class="fa-solid {{ $ic }}"></i>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="submit" class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let activeMenuCategory = "{{ request('kategori') ?: 'semua' }}";
    let activeCategoryStatus = 'semua';

    function switchTab(tab) {
        const tabBtnMenu = document.getElementById('tabBtnMenu');
        const tabBtnKategori = document.getElementById('tabBtnKategori');
        const tabContentMenu = document.getElementById('tabContentMenu');
        const tabContentKategori = document.getElementById('tabContentKategori');
        const headerActionMenu = document.getElementById('headerActionMenu');
        const headerActionKategori = document.getElementById('headerActionKategori');

        if (tab === 'kategori') {
            tabBtnMenu.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';
            tabBtnKategori.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a] cursor-pointer';
            tabContentMenu.classList.add('hidden');
            tabContentKategori.classList.remove('hidden');
            if (headerActionMenu) headerActionMenu.classList.add('hidden');
            if (headerActionKategori) headerActionKategori.classList.remove('hidden');
            history.replaceState(null, null, '?tab=kategori');
        } else {
            tabBtnMenu.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a] cursor-pointer';
            tabBtnKategori.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800 cursor-pointer';
            tabContentMenu.classList.remove('hidden');
            tabContentKategori.classList.add('hidden');
            if (headerActionMenu) headerActionMenu.classList.remove('hidden');
            if (headerActionKategori) headerActionKategori.classList.add('hidden');
            history.replaceState(null, null, '{{ route("admin.menus.index") }}');
        }
    }

    function setMenuCategoryFilter(slug) {
        activeMenuCategory = slug;
        document.querySelectorAll('.menu-cat-btn').forEach(btn => {
            const isMatch = btn.dataset.menuCat === slug;
            const isAllBtn = btn.dataset.menuCat === 'semua';
            if (isMatch) {
                btn.className = 'menu-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer bg-[#e8503a] text-white shadow-xs ' + (isAllBtn ? '' : 'flex items-center gap-1.5');
            } else {
                btn.className = 'menu-cat-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200 ' + (isAllBtn ? '' : 'flex items-center gap-1.5');
            }
        });
        filterMenus();
    }

    function filterMenus() {
        const searchInput = document.getElementById('searchMenuInput');
        const resetBtn = document.getElementById('resetMenuFilterBtn');
        const emptyState = document.getElementById('emptyMenuSearch');
        const cards = document.querySelectorAll('.menu-card');

        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(card => {
            const text = card.dataset.menuSearch || '';
            const cat = card.dataset.menuCategory || '';
            const matchText = text.includes(keyword);
            const matchCat = activeMenuCategory === 'semua' || cat === activeMenuCategory;

            if (matchText && matchCat) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (resetBtn) {
            if (keyword !== '' || activeMenuCategory !== 'semua') {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
        }

        if (emptyState && cards.length > 0) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    }

    function resetMenuFilters() {
        const searchInput = document.getElementById('searchMenuInput');
        if (searchInput) searchInput.value = '';
        setMenuCategoryFilter('semua');
    }

    function setCategoryStatusFilter(status) {
        activeCategoryStatus = status;
        document.querySelectorAll('.cat-filter-btn').forEach(btn => {
            if (btn.dataset.catFilter === status) {
                btn.className = 'cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap bg-[#e8503a] text-white shadow-xs cursor-pointer';
            } else {
                btn.className = 'cat-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap bg-slate-100 text-slate-600 hover:bg-slate-200 cursor-pointer';
            }
        });
        filterCategories();
    }

    function filterCategories() {
        const searchInput = document.getElementById('searchCategoryInput');
        const resetBtn = document.getElementById('resetCategoryFilterBtn');
        const emptyState = document.getElementById('emptyCategorySearch');
        const cards = document.querySelectorAll('.category-card');

        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.dataset.catName || '';
            const status = card.dataset.catStatus || '';
            const matchName = name.includes(keyword);
            const matchStatus = activeCategoryStatus === 'semua' || status === activeCategoryStatus;

            if (matchName && matchStatus) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (resetBtn) {
            if (keyword !== '' || activeCategoryStatus !== 'semua') {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
        }

        if (emptyState && cards.length > 0) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    }

    function resetCategoryFilters() {
        const searchInput = document.getElementById('searchCategoryInput');
        if (searchInput) searchInput.value = '';
        setCategoryStatusFilter('semua');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'kategori') {
            switchTab('kategori');
        }
        if (urlParams.get('cari') || (urlParams.get('kategori') && urlParams.get('kategori') !== 'semua')) {
            filterMenus();
        }
    });

    function highlightIconButtons(selector, activeIcon) {
        document.querySelectorAll(selector).forEach(btn => {
            if (btn.dataset.icon === activeIcon) {
                btn.classList.add('border-[#e8503a]', 'bg-orange-50', 'text-[#e8503a]', 'ring-2', 'ring-orange-500/20');
                btn.classList.remove('bg-white', 'border-slate-200', 'text-slate-700');
            } else {
                btn.classList.remove('border-[#e8503a]', 'bg-orange-50', 'text-[#e8503a]', 'ring-2', 'ring-orange-500/20');
                btn.classList.add('bg-white', 'border-slate-200', 'text-slate-700');
            }
        });
    }

    function openAddCategoryModal() {
        selectAddIcon('fa-utensils');
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }
    function closeAddCategoryModal() { document.getElementById('addCategoryModal').classList.add('hidden'); }
    function selectAddIcon(iconClass) {
        document.getElementById('addIconInput').value = iconClass;
        highlightIconButtons('.add-icon-btn', iconClass);
    }

    function openEditCategoryModal(id, name, icon) {
        const form = document.getElementById('editCategoryForm');
        form.action = "{{ url('admin/categories') }}/" + id;
        document.getElementById('editCategoryName').value = name;
        const selected = icon || 'fa-utensils';
        selectEditIcon(selected);
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }
    function closeEditCategoryModal() { document.getElementById('editCategoryModal').classList.add('hidden'); }
    function selectEditIcon(iconClass) {
        document.getElementById('editIconInput').value = iconClass;
        highlightIconButtons('.edit-icon-btn', iconClass);
    }
</script>
@endsection