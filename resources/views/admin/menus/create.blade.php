@extends('layouts.app')
@section('title', 'Tambah Menu Baru - Admin RasaKita')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-10">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
        <h1 class="text-xl font-extrabold text-slate-900 mb-6">Tambah Menu Baru</h1>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Menu *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ayam Geprek" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori *</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Harga (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" required min="1" placeholder="15000" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Awal *</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" required min="0" placeholder="50" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi *</label>
                <textarea name="description" rows="3" required placeholder="Tuliskan deskripsi menu..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">{{ old('description') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gambar *</label>
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs text-slate-600">
                <p class="text-[11px] text-slate-400 mt-1">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
            </div>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }} class="w-4 h-4 text-[#e8503a] rounded">
                <span class="text-xs font-bold text-slate-700">Tandai sebagai Menu Populer</span>
            </label>
            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('admin.menus.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600">Batal</a>
                <button type="submit" class="btn-brand px-6 py-2.5 rounded-xl text-xs font-bold">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection