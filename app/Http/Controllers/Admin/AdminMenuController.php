<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AdminMenuController extends Controller
{
    private function getInCartMenuIds(): array
    {
        $tracker = Cache::store('database')->get('global_active_carts', []);
        $ids = [];
        foreach ($tracker as $menuIds) {
            if (is_array($menuIds)) {
                $ids = array_merge($ids, $menuIds);
            }
        }
        return array_values(array_unique(array_map('intval', $ids)));
    }

    public function index(Request $request)
    {
        $categories = Category::withCount('menus')->get();
        $query = Menu::with('category')->searchByName($request->input('cari'))->latest();

        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->kategori));
        }

        $menus = $query->paginate(12)->withQueryString();
        $inCartMenuIds = $this->getInCartMenuIds();

        return view('admin.menus.index', compact('menus', 'categories', 'inCartMenuIds'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateMenuRequest($request);
        $imagePath = $this->encodeImageToDatabase($request->file('image_file'));
        $slug = $this->generateUniqueSlug($validated['name']);

        Menu::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_popular' => $request->boolean('is_popular'),
            'is_available' => true,
            'reviews_count' => 1,
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        $categories = Category::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $this->validateMenuRequest($request, $menu);

        $imagePath = $menu->image;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->encodeImageToDatabase($request->file('image_file'));
        }

        $slug = $menu->slug;
        if ($menu->name !== $validated['name'] || empty($slug)) {
            $slug = $this->generateUniqueSlug($validated['name'], $menu->id);
        }

        $menu->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_popular' => $request->boolean('is_popular'),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu "' . $menu->name . '" berhasil diperbarui!');
    }

    private function validateMenuRequest(Request $request, ?Menu $menu = null): array
    {
        $request->merge([
            'name' => trim((string) $request->name),
            'description' => trim((string) $request->description),
        ]);

        $imageRulePrefix = ($menu && $menu->image) ? 'nullable' : 'required';

        return $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string|min:3',
            'image_file' => $imageRulePrefix . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_popular' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.min' => 'Harga menu minimal Rp 1.',
            'stock.required' => 'Stok awal wajib diisi.',
            'description.required' => 'Deskripsi menu wajib diisi.',
            'description.min' => 'Deskripsi menu minimal 3 karakter.',
            'image_file.required' => 'Foto menu wajib dipilih dari perangkat Anda.',
            'image_file.image' => 'File yang dipilih harus berupa gambar.',
            'image_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $exists = Menu::where('slug', $baseSlug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        return $exists ? $baseSlug . '-' . strtolower(Str::random(4)) : $baseSlug;
    }

    public function toggleFavorite(Menu $menu)
    {
        $menu->update(['is_popular' => !$menu->is_popular]);
        $status = $menu->is_popular ? 'ditandai sebagai Menu Favorit' : 'dihapus dari Menu Favorit';
        return back()->with('success', 'Menu "' . $menu->name . '" berhasil ' . $status . '!');
    }

    public function destroy(Menu $menu)
    {
        if (in_array((int) $menu->id, $this->getInCartMenuIds(), true)) {
            return back()->with('error', 'Menu "' . $menu->name . '" tidak dapat dihapus karena masih berada di keranjang pelanggan!');
        }

        $name = $menu->name;
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu "' . $name . '" berhasil dihapus!');
    }

    public function restock(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'mode' => 'required|in:add,set',
            'amount' => 'required|integer|min:0',
        ]);

        if ($validated['mode'] === 'add') {
            $menu->increment('stock', $validated['amount']);
            $pesan = "Stok {$menu->name} berhasil ditambah +{$validated['amount']} (Total stok sekarang: {$menu->fresh()->stock}).";
        } else {
            $menu->update(['stock' => $validated['amount']]);
            $pesan = "Stok {$menu->name} berhasil diatur menjadi {$validated['amount']}.";
        }

        return back()->with('success', $pesan);
    }

    private function encodeImageToDatabase($file): string
    {
        $raw = file_get_contents($file->getRealPath());
        if (function_exists('imagecreatefromstring')) {
            $img = @imagecreatefromstring($raw);
            if ($img !== false) {
                $w = imagesx($img);
                $h = imagesy($img);
                $targetW = $w > 600 ? 600 : $w;
                $targetH = $w > 600 ? (int) round(($h / $w) * 600) : $h;

                // Always re-encode onto a white canvas so PNG transparency doesn't turn black and output stays compact JPEG
                $canvas = imagecreatetruecolor($targetW, $targetH);
                $white = imagecolorallocate($canvas, 255, 255, 255);
                imagefill($canvas, 0, 0, $white);
                imagecopyresampled($canvas, $img, 0, 0, 0, 0, $targetW, $targetH, $w, $h);

                ob_start();
                imagejpeg($canvas, null, 78);
                $encoded = ob_get_clean();
                unset($canvas, $img);

                if ($encoded !== false && $encoded !== '') {
                    return 'data:image/jpeg;base64,' . base64_encode($encoded);
                }
            }
        }

        $mime = $file->getMimeType() ?: 'image/jpeg';
        return 'data:' . $mime . ';base64,' . base64_encode($raw);
    }
}