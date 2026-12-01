@extends('layouts.app')
@section('title', 'Kelola Kategori Menu - Admin RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.menus.index') }}" class="text-xs text-slate-400 hover:text-[#e8503a]">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Kelola Menu
                </a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Kategori Menu</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Atur kategori makanan & minuman. Kategori yang Anda tambahkan otomatis muncul pada pilihan filter di beranda.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button 
                type="button" 
                onclick="openAddCategoryModal()" 
                class="btn-brand px-5 py-2.5 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-sm"
            >
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>
    </div>

    <!-- Category Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse($categories as $category)
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md hover:border-orange-200/80 transition-all flex flex-col justify-between space-y-4 group">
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
                    <a 
                        href="{{ route('admin.menus.index', ['kategori' => $category->slug]) }}" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-[#fff1ee] text-slate-700 hover:text-[#e8503a] font-bold text-[11px] transition"
                        title="Lihat daftar menu di kategori {{ $category->name }}"
                    >
                        <i class="fa-solid fa-utensils text-[10px]"></i>
                        <span>{{ $category->menus_count }} Menu</span>
                    </a>

                    <div class="flex items-center gap-1.5">
                        <button 
                            type="button" 
                            onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->icon) }}')" 
                            class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-bold transition flex items-center gap-1"
                            title="Edit Kategori"
                        >
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit</span>
                        </button>

                        @if($category->menus_count === 0)
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori &quot;{{ addslashes($category->name) }}&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition" title="Hapus Kategori">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        @else
                            <button 
                                type="button" 
                                onclick="alert('Kategori &quot;{{ addslashes($category->name) }}&quot; masih digunakan oleh {{ $category->menus_count }} menu. Pindahkan atau hapus menu terlebih dahulu sebelum menghapus kategori ini.')" 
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
                <p class="text-xs text-slate-400 mt-1">Klik tombol "Tambah Kategori Baru" untuk membuat kategori pertama.</p>
            </div>
        @endforelse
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
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Ikon</label>
                <input type="hidden" name="icon" id="addIconInput" value="fa-utensils">
                <div class="grid grid-cols-6 gap-2 p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                    @foreach(['fa-drumstick-bite', 'fa-bowl-rice', 'fa-bowl-food', 'fa-mug-hot', 'fa-glass-water', 'fa-cookie-bite', 'fa-ice-cream', 'fa-burger', 'fa-pizza-slice', 'fa-fish', 'fa-leaf', 'fa-utensils'] as $ic)
                        <button type="button" data-icon="{{ $ic }}" onclick="selectAddIcon('{{ $ic }}')" class="add-icon-btn p-2.5 rounded-xl bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm transition">
                            <i class="fa-solid {{ $ic }}"></i>
                        </button>
                    @endforeach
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
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Ikon</label>
                <input type="hidden" name="icon" id="editIconInput" value="fa-utensils">
                <div class="grid grid-cols-6 gap-2 p-2.5 bg-slate-50 rounded-xl border border-slate-100">
                    @foreach(['fa-drumstick-bite', 'fa-bowl-rice', 'fa-bowl-food', 'fa-mug-hot', 'fa-glass-water', 'fa-cookie-bite', 'fa-ice-cream', 'fa-burger', 'fa-pizza-slice', 'fa-fish', 'fa-leaf', 'fa-utensils'] as $ic)
                        <button type="button" data-icon="{{ $ic }}" onclick="selectEditIcon('{{ $ic }}')" class="edit-icon-btn p-2.5 rounded-xl bg-white border border-slate-200 hover:border-orange-500 text-center text-slate-700 text-sm transition">
                            <i class="fa-solid {{ $ic }}"></i>
                        </button>
                    @endforeach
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
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }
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
    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
    function selectEditIcon(iconClass) {
        document.getElementById('editIconInput').value = iconClass;
        highlightIconButtons('.edit-icon-btn', iconClass);
    }
</script>
@endsection