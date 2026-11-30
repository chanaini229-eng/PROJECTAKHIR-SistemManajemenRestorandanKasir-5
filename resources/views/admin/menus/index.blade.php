@extends('layouts.app')
@section('title', 'Kelola Menu & Kategori - Admin RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Menu & Kategori</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola daftar menu makanan, minuman, serta kategori pilihan yang tampil di beranda.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a 
                href="{{ route('admin.menus.create') }}" 
                class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-sm"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Menu Baru</span>
            </a>
        </div>
    </div>

    <!-- Tabs Navigation (Menyatukan Menu dan Kategori) -->
    <div class="flex items-center gap-2 border-b border-slate-200 mb-6">
        <button 
            type="button" 
            id="tabBtnMenu" 
            onclick="switchTab('menu')" 
            class="px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a]"
        >
            <i class="fa-solid fa-utensils"></i>
            <span>Daftar Menu ({{ $menus->total() }})</span>
        </button>
        <button 
            type="button" 
            id="tabBtnKategori" 
            onclick="switchTab('kategori')" 
            class="px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800"
        >
            <i class="fa-solid fa-tags"></i>
            <span>Kelola Kategori ({{ $categories->count() }})</span>
        </button>
    </div>

    <!-- TAB CONTENT 1: DAFTAR MENU -->
    <div id="tabContentMenu" class="space-y-6">
        <!-- Filter & Search Bar -->
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <!-- Filter Kategori Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none flex-1">
                <a 
                    href="{{ route('admin.menus.index', ['kategori' => 'semua', 'cari' => request('cari')]) }}" 
                    class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap {{ empty(request('kategori')) || request('kategori') === 'semua' ? 'bg-[#e8503a] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                >
                    Semua ({{ $menus->total() }})
                </a>
                @foreach($categories as $cat)
                    <a 
                        href="{{ route('admin.menus.index', ['kategori' => $cat->slug, 'cari' => request('cari')]) }}" 
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap flex items-center gap-1.5 {{ request('kategori') === $cat->slug ? 'bg-[#e8503a] text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                    >
                        <i class="fa-solid {{ $cat->icon ?: 'fa-utensils' }} text-[10px]"></i>
                        <span>{{ $cat->name }} ({{ $cat->menus_count }})</span>
                    </a>
                @endforeach
            </div>

            <!-- Search Box -->
            <form action="{{ route('admin.menus.index') }}" method="GET" class="flex items-center gap-2">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input 
                        type="text" 
                        name="cari" 
                        value="{{ request('cari') }}" 
                        placeholder="Cari menu..." 
                        class="pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500"
                    >
                </div>
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">
                    Cari
                </button>
                @if(request('cari') || (request('kategori') && request('kategori') !== 'semua'))
                    <a href="{{ route('admin.menus.index') }}" class="text-xs text-slate-400 hover:text-[#e8503a] font-semibold">Reset</a>
                @endif
            </form>
        </div>

        <!-- Menu Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
            @forelse($menus as $menu)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow">
                    <div class="relative h-40 bg-slate-100">
                        <img 
                            src="{{ $menu->image }}" 
                            alt="{{ $menu->name }}" 
                            class="w-full h-full object-cover" 
                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';"
                        >
                        <span class="absolute top-2.5 left-2.5 bg-black/60 backdrop-blur-md text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $menu->category->name }}
                        </span>
                        @if($menu->is_popular)
                            <span class="absolute top-2.5 right-2.5 bg-[#e8503a] text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">
                                Populer
                            </span>
                        @endif
                    </div>
                    <div class="p-4 flex flex-col flex-grow justify-between space-y-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 line-clamp-1" title="{{ $menu->name }}">{{ $menu->name }}</h3>
                            <p class="text-[11px] text-slate-500 line-clamp-2 mt-1">{{ $menu->description }}</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-base font-extrabold text-[#e8503a]">{{ $menu->formatted_price }}</p>

                            <button type="button" onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}')" class="w-full btn-brand py-2 px-3 rounded-xl text-xs font-bold flex items-center justify-center gap-1.5 shadow-xs">
                                <i class="fa-solid fa-cart-plus text-xs"></i>
                                <span>Tambah Pesanan</span>
                            </button>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                                <a href="{{ route('admin.menus.edit', $menu->id) }}" class="py-2 px-3 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold text-center transition">
                                    <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                </a>
                                <form action="{{ route('admin.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition">
                                        <i class="fa-solid fa-trash mr-1"></i>Hapus
                                    </button>
                                </form>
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
        </div>

        <div class="mt-8">{{ $menus->links() }}</div>
    </div>

    <!-- TAB CONTENT 2: KELOLA KATEGORI -->
    <div id="tabContentKategori" class="hidden space-y-6">
        <div class="flex items-center justify-between bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Daftar Kategori Menu</h3>
                <p class="text-xs text-slate-500">Kategori ini otomatis muncul sebagai tombol filter di beranda pelanggan.</p>
            </div>
            <button 
                type="button" 
                onclick="openAddCategoryModal()" 
                class="btn-brand px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-sm"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @forelse($categories as $category)
                <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl shadow-xs">
                                <i class="fa-solid {{ $category->icon ?: 'fa-utensils' }}"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-800">{{ $category->name }}</h3>
                                <p class="text-[11px] text-slate-400 font-mono">slug: {{ $category->slug }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-50 text-xs">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold text-[11px]">
                            <i class="fa-solid fa-utensils text-[10px] text-slate-400"></i>
                            {{ $category->menus_count }} Menu
                        </span>

                        <div class="flex items-center gap-1">
                            <button 
                                type="button" 
                                onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->icon) }}')" 
                                class="px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 text-xs font-semibold transition"
                                title="Edit Kategori"
                            >
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            @if($category->menus_count === 0)
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori &quot;{{ addslashes($category->name) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 text-xs font-semibold transition" title="Hapus Kategori">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @else
                                <button 
                                    type="button" 
                                    onclick="alert('Kategori &quot;{{ addslashes($category->name) }}&quot; masih digunakan oleh {{ $category->menus_count }} menu. Hapus atau pindahkan menu terlebih dahulu sebelum menghapus kategori ini.')" 
                                    class="px-2.5 py-1.5 rounded-lg text-slate-300 cursor-not-allowed text-xs font-semibold"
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
        </div>
    </div>

</div>

<!-- Modal Tambah Kategori -->
<div id="addCategoryModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-base">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tambah Kategori Baru</h3>
            </div>
            <button type="button" onclick="closeAddCategoryModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                <input 
                    type="text" 
                    name="name" 
                    required 
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-medium" 
                    placeholder="Contoh: Dessert, Kopi, Seafood..."
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Ikon</label>
                <div class="grid grid-cols-6 gap-2 mb-2 p-2 bg-slate-50 rounded-xl border border-slate-100">
                    <button type="button" onclick="selectAddIcon('fa-drumstick-bite')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Ayam"><i class="fa-solid fa-drumstick-bite"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-bowl-rice')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Nasi"><i class="fa-solid fa-bowl-rice"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-bowl-food')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Mie/Bakso"><i class="fa-solid fa-bowl-food"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-mug-hot')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Minuman Panas"><i class="fa-solid fa-mug-hot"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-glass-water')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Minuman Dingin"><i class="fa-solid fa-glass-water"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-cookie-bite')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Cemilan"><i class="fa-solid fa-cookie-bite"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-ice-cream')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Es / Dessert"><i class="fa-solid fa-ice-cream"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-burger')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Burger / Roti"><i class="fa-solid fa-burger"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-pizza-slice')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Pizza"><i class="fa-solid fa-pizza-slice"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-fish')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Ikan / Seafood"><i class="fa-solid fa-fish"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-leaf')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Sayur / Salad"><i class="fa-solid fa-leaf"></i></button>
                    <button type="button" onclick="selectAddIcon('fa-utensils')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Umum"><i class="fa-solid fa-utensils"></i></button>
                </div>
                <div class="flex items-center gap-2">
                    <div id="addIconPreview" class="w-10 h-10 rounded-xl bg-orange-50 text-[#e8503a] flex items-center justify-center text-lg border border-orange-200">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <input 
                        type="text" 
                        name="icon" 
                        id="addIconInput" 
                        value="fa-utensils" 
                        class="flex-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-mono" 
                        placeholder="Contoh: fa-ice-cream"
                    >
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-base">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Edit Kategori Menu</h3>
            </div>
            <button type="button" onclick="closeEditCategoryModal()" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:bg-slate-100">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
                <input 
                    type="text" 
                    name="name" 
                    id="editCategoryName" 
                    required 
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 font-medium"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Ikon</label>
                <div class="grid grid-cols-6 gap-2 mb-2 p-2 bg-slate-50 rounded-xl border border-slate-100">
                    <button type="button" onclick="selectEditIcon('fa-drumstick-bite')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Ayam"><i class="fa-solid fa-drumstick-bite"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-bowl-rice')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Nasi"><i class="fa-solid fa-bowl-rice"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-bowl-food')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Mie/Bakso"><i class="fa-solid fa-bowl-food"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-mug-hot')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Minuman Panas"><i class="fa-solid fa-mug-hot"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-glass-water')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Minuman Dingin"><i class="fa-solid fa-glass-water"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-cookie-bite')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Cemilan"><i class="fa-solid fa-cookie-bite"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-ice-cream')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Es / Dessert"><i class="fa-solid fa-ice-cream"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-burger')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Burger / Roti"><i class="fa-solid fa-burger"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-pizza-slice')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Pizza"><i class="fa-solid fa-pizza-slice"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-fish')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Ikan / Seafood"><i class="fa-solid fa-fish"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-leaf')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Sayur / Salad"><i class="fa-solid fa-leaf"></i></button>
                    <button type="button" onclick="selectEditIcon('fa-utensils')" class="icon-choice p-2 rounded-lg bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm" title="Umum"><i class="fa-solid fa-utensils"></i></button>
                </div>
                <div class="flex items-center gap-2">
                    <div id="editIconPreview" class="w-10 h-10 rounded-xl bg-orange-50 text-[#e8503a] flex items-center justify-center text-lg border border-orange-200">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <input 
                        type="text" 
                        name="icon" 
                        id="editIconInput" 
                        class="flex-1 px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm font-mono"
                    >
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">
                    Batal
                </button>
                <button type="submit" class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(tab) {
        const tabBtnMenu = document.getElementById('tabBtnMenu');
        const tabBtnKategori = document.getElementById('tabBtnKategori');
        const tabContentMenu = document.getElementById('tabContentMenu');
        const tabContentKategori = document.getElementById('tabContentKategori');

        if (tab === 'kategori') {
            tabBtnMenu.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800';
            tabBtnKategori.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a]';
            tabContentMenu.classList.add('hidden');
            tabContentKategori.classList.remove('hidden');
            history.replaceState(null, null, '?tab=kategori');
        } else {
            tabBtnMenu.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-[#e8503a] text-[#e8503a]';
            tabBtnKategori.className = 'px-5 py-3 font-bold text-xs sm:text-sm border-b-2 flex items-center gap-2 transition-all border-transparent text-slate-500 hover:text-slate-800';
            tabContentMenu.classList.remove('hidden');
            tabContentKategori.classList.add('hidden');
            history.replaceState(null, null, '{{ route("admin.menus.index") }}');
        }
    }

    // Cek parameter ?tab=kategori saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('tab') === 'kategori') {
            switchTab('kategori');
        }
    });

    function openAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }

    function selectAddIcon(iconClass) {
        document.getElementById('addIconInput').value = iconClass;
        document.getElementById('addIconPreview').innerHTML = '<i class="fa-solid ' + iconClass + '"></i>';
    }

    document.getElementById('addIconInput').addEventListener('input', function() {
        document.getElementById('addIconPreview').innerHTML = '<i class="fa-solid ' + (this.value || 'fa-utensils') + '"></i>';
    });

    function openEditCategoryModal(id, name, icon) {
        const form = document.getElementById('editCategoryForm');
        form.action = "{{ url('admin/categories') }}/" + id;
        document.getElementById('editCategoryName').value = name;
        document.getElementById('editIconInput').value = icon || 'fa-utensils';
        document.getElementById('editIconPreview').innerHTML = '<i class="fa-solid ' + (icon || 'fa-utensils') + '"></i>';
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }
    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }

    function selectEditIcon(iconClass) {
        document.getElementById('editIconInput').value = iconClass;
        document.getElementById('editIconPreview').innerHTML = '<i class="fa-solid ' + iconClass + '"></i>';
    }

    document.getElementById('editIconInput').addEventListener('input', function() {
        document.getElementById('editIconPreview').innerHTML = '<i class="fa-solid ' + (this.value || 'fa-utensils') + '"></i>';
    });
</script>
@endsection
