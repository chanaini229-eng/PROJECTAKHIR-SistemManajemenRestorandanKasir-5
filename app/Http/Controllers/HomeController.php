<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('menus')->get();

        $selectedCategory = $request->query('kategori');
        $search = $request->query('cari');

        // Popular Menus query (for the featured row shown in screenshot)
        $popularMenus = Menu::with('category')
            ->where('is_available', true)
            ->where('is_popular', true)
            ->take(5)
            ->get();

        // All menus or filtered menus
        $menuQuery = Menu::with('category')->where('is_available', true);

        if ($selectedCategory && $selectedCategory !== 'semua') {
            $menuQuery->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        $keyword = trim((string) $search);
        if ($keyword !== '') {
            $lowerKeyword = '%' . mb_strtolower($keyword) . '%';
            $menuQuery->where(function ($q) use ($lowerKeyword) {
                $q->whereRaw('LOWER(name) LIKE ?', [$lowerKeyword])
                  ->orWhereRaw('LOWER(description) LIKE ?', [$lowerKeyword])
                  ->orWhereHas('category', function ($catQ) use ($lowerKeyword) {
                      $catQ->whereRaw('LOWER(name) LIKE ?', [$lowerKeyword]);
                  });
            });
        }

        $allMenus = $menuQuery->get();

        return view('pelanggan.dashboard', compact('categories', 'popularMenus', 'allMenus', 'selectedCategory', 'search'));
    }

    public function about()
    {
        return view('pelanggan.about');
    }

    public function contact()
    {
        return view('pelanggan.contact');
    }
}