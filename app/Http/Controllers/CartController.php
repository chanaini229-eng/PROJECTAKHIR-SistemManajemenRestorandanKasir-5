<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class CartController extends Controller
{
    private function syncGlobalCartTracker(array $cart)
    {
        $sessionKey = Auth::check() ? 'user_' . Auth::id() : 'guest_' . session()->getId();
        $tracker = Cache::store('database')->get('global_active_carts', []);

        if (empty($cart)) {
            unset($tracker[$sessionKey]);
        } else {
            $tracker[$sessionKey] = array_map('intval', array_keys($cart));
        }

        Cache::store('database')->put('global_active_carts', $tracker, now()->addDays(7));
    }

    public function index()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.menus.index')->with('error', 'Admin tidak diperbolehkan melakukan pemesanan.');
        }

        $cart = session()->get('cart', []);
        if (!empty($cart)) {
            $missingImageIds = array_keys(array_filter($cart, fn ($item) => empty($item['image'])));
            if (!empty($missingImageIds)) {
                $menuImages = Menu::whereIn('id', $missingImageIds)->get()->pluck('image', 'id');
                foreach ($missingImageIds as $id) {
                    if (isset($menuImages[$id])) {
                        $cart[$id]['image'] = $menuImages[$id];
                    }
                }
            }
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 0;
        $total = $subtotal;

        return view('pelanggan.cart', compact('cart', 'subtotal', 'deliveryFee', 'total'));
    }

    public function add(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Admin tidak dapat memesan makanan.'], 403);
            }
            return back()->with('error', 'Admin tidak dapat memesan makanan.');
        }

        $request->validate([
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'nullable|integer|min:1',
            'notes'    => 'nullable|string|max:255',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $quantity = $request->input('quantity', 1);
        $notes = $request->input('notes', '');

        $cart = session()->get('cart', []);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $quantity;
            if ($notes) {
                $cart[$menu->id]['notes'] = $notes;
            }
        } else {
            // Avoid storing large base64 data URIs inside cookie-backed sessions
            $cartImage = str_starts_with((string) $menu->image, 'data:') ? null : $menu->image;

            $cart[$menu->id] = [
                'id'       => $menu->id,
                'name'     => $menu->name,
                'price'    => (float) $menu->price,
                'quantity' => $quantity,
                'image'    => $cartImage,
                'category' => $menu->category ? $menu->category->name : 'Umum',
                'notes'    => $notes,
            ];
        }

        session()->put('cart', $cart);
        $this->syncGlobalCartTracker($cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'     => 'success',
                'message'    => "{$menu->name} berhasil ditambahkan ke keranjang!",
                'cart_count' => $cartCount,
                'cart'       => $cart,
            ]);
        }

        return back()->with('success', "{$menu->name} berhasil ditambahkan ke keranjang!");
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_id'  => 'required',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);
        $menuId = $request->menu_id;
        $quantity = $request->quantity;

        if (isset($cart[$menuId])) {
            if ($quantity <= 0) {
                unset($cart[$menuId]);
            } else {
                $cart[$menuId]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
            $this->syncGlobalCartTracker($cart);
        }

        if ($request->wantsJson() || $request->ajax()) {
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $deliveryFee = 0;
            $total = $subtotal;
            $cartCount = array_sum(array_column($cart, 'quantity'));

            return response()->json([
                'status'          => 'success',
                'cart_count'      => $cartCount,
                'subtotal'        => $subtotal,
                'deliveryFee'     => $deliveryFee,
                'total'           => $total,
                'formatted_total' => 'Rp ' . number_format($total, 0, ',', '.'),
            ]);
        }

        return back()->with('success', 'Keranjang belanja berhasil diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate(['menu_id' => 'required']);

        $cart = session()->get('cart', []);
        $menuId = $request->menu_id;

        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            session()->put('cart', $cart);
            $this->syncGlobalCartTracker($cart);
        }

        return back()->with('info', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        session()->forget('cart');
        $this->syncGlobalCartTracker([]);
        return back()->with('info', 'Keranjang pesanan dikosongkan.');
    }
}