<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menus')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'icon' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = Category::where('slug', $baseSlug)->exists()
            ? $baseSlug . '-' . strtolower(Str::random(4))
            : $baseSlug;

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'icon' => $validated['icon'] ?: 'fa-utensils',
        ]);

        return back()->with('success', 'Kategori baru "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'icon' => 'nullable|string|max:50',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        $data = [
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?: 'fa-utensils',
        ];

        if ($category->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']);
            $data['slug'] = Category::where('slug', $baseSlug)->where('id', '!=', $category->id)->exists()
                ? $baseSlug . '-' . strtolower(Str::random(4))
                : $baseSlug;
        }

        $category->update($data);

        return back()->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui!');
    }

    public function destroy(Category $category)
    {
        $menusCount = $category->menus()->count();
        if ($menusCount > 0) {
            return back()->with('error', 'Kategori "' . $category->name . '" tidak dapat dihapus karena masih digunakan oleh ' . $menusCount . ' menu.');
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', 'Kategori "' . $name . '" berhasil dihapus!');
    }
}
