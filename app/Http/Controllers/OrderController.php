<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Keranjang Anda masih kosong. Silakan pilih menu terlebih dahulu!');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 0;
        $total = $subtotal;

        $user = Auth::user();

        return view('pelanggan.checkout', compact('cart', 'subtotal', 'deliveryFee', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong!');
        }

        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'nullable|string|max:20',
            'customer_address' => 'required|integer|min:1',
            'payment_method'   => 'required|in:qris,transfer_bank,tunai',
            'notes'            => 'nullable|string|max:1000',
        ], [
            'customer_address.required' => 'Nomor meja wajib diisi.',
            'customer_address.integer'  => 'Nomor meja harus berupa angka.',
            'customer_address.min'      => 'Nomor meja minimal angka 1 dan tidak boleh minus.',
        ]);

        $customerPhone = trim((string) ($validated['customer_phone'] ?? ''));
        $validated['customer_phone'] = $customerPhone !== '' ? $customerPhone : '-';

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 0;
        $total = $subtotal;

        $orderNumber = 'RSK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        try {
            $order = DB::transaction(function () use ($validated, $subtotal, $deliveryFee, $total, $orderNumber, $cart) {
                // Validasi dan kurangi stok setiap menu
                foreach ($cart as $item) {
                    if (!empty($item['id'])) {
                        $menu = Menu::lockForUpdate()->find($item['id']);
                        if (!$menu || $menu->stock < $item['quantity']) {
                            throw new \Exception('Stok untuk menu "' . ($item['name'] ?? 'pilihan') . '" tidak mencukupi (tersisa ' . ($menu->stock ?? 0) . ').');
                        }
                        $menu->decrement('stock', $item['quantity']);
                    }
                }

                $order = Order::create([
                    'order_number'     => $orderNumber,
                    'user_id'          => Auth::id(),
                    'customer_name'    => $validated['customer_name'],
                    'customer_phone'   => $validated['customer_phone'],
                    'customer_address' => (string) $validated['customer_address'],
                    'notes'            => $validated['notes'] ?? null,
                    'subtotal'         => $subtotal,
                    'delivery_fee'     => $deliveryFee,
                    'total_price'      => $total,
                    'payment_method'   => $validated['payment_method'],
                    'payment_status'   => 'pending',
                    'order_status'     => 'diproses',
                ]);

                foreach ($cart as $item) {
                    OrderItem::create([
                        'order_id'  => $order->id,
                        'menu_id'   => $item['id'] ?? null,
                        'menu_name' => $item['name'],
                        'price'     => $item['price'],
                        'quantity'  => $item['quantity'],
                        'subtotal'  => $item['price'] * $item['quantity'],
                        'notes'     => $item['notes'] ?? null,
                    ]);
                }

                return $order;
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        $tracker = Cache::store('database')->get('global_active_carts', []);
        unset($tracker['user_' . auth()->id()], $tracker['guest_' . session()->getId()]);
        Cache::store('database')->put('global_active_carts', $tracker, now()->addDays(7));

        return redirect()->route('order.receipt', $order->id);
    }

    public function receipt(Order $order)
    {
        if (!in_array(Auth::user()->role, ['admin', 'kasir']) && Auth::id() !== $order->user_id) {
            abort(403, 'Akses Ditolak: Anda tidak dapat melihat laporan transaksi / struk milik pelanggan lain.');
        }

        $order->load('items');

        return view('pelanggan.receipt', compact('order'));
    }

    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items')
            ->latest()
            ->paginate(10);

        $totalSpent = Order::where('user_id', Auth::id())
            ->where('payment_status', 'paid')
            ->sum('total_price');

        $totalOrders = Order::where('user_id', Auth::id())->count();

        return view('pelanggan.history', compact('orders', 'totalSpent', 'totalOrders'));
    }
}