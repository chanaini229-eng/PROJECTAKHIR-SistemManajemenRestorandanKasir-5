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

        // Popular Menus query
        $popularMenus = Menu::with('category')
            ->where('is_available', true)
            ->where('is_popular', true)
            ->take(5)
            ->get();

        // All available menus so client-side live typing always filters across the complete catalog
        $allMenus = Menu::with('category')
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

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