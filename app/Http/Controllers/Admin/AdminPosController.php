<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Menu::with('category');

        if ($request->filled('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%');
        }
        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        $menus = $query->get();
        $customers = User::where('role', 'pelanggan')->orderBy('name')->get();
        $cart = session()->get('cart', []);

        return view('admin.pos.index', compact('menus', 'categories', 'customers', 'cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Keranjang kasir masih kosong!');
        }

        $validated = $request->validate([
            'target_user_id'   => 'nullable|exists:users,id',
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'payment_method'   => 'required|in:tunai,qris,transfer_bank',
            'cash_received'    => 'nullable|numeric|min:0',
            'delivery_fee'     => 'nullable|numeric|min:0',
            'notes'            => 'nullable|string|max:1000',
        ]);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $deliveryFee = 0;
        $total = $subtotal;

        // Validasi uang tunai diterima
        $cashReceived = null;
        if ($validated['payment_method'] === 'tunai') {
            $cashReceived = (float) ($validated['cash_received'] ?? 0);
            if ($cashReceived < $total) {
                return back()->with('error', 'Uang tunai diterima tidak boleh kurang dari total tagihan (Rp ' . number_format($total, 0, ',', '.') . ').');
            }
        }

        $orderUserId = !empty($validated['target_user_id']) ? $validated['target_user_id'] : auth()->id();
        $orderNumber = 'KSR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $targetCustomer = !empty($validated['target_user_id'])
            ? User::find($validated['target_user_id'])
            : null;

        $customerPhone = !empty($validated['customer_phone'])
            ? $validated['customer_phone']
            : ($targetCustomer?->phone ?: '-');

        $customerAddress = !empty($validated['customer_address'])
            ? $validated['customer_address']
            : ($targetCustomer?->address ?: 'Dine-In / Transaksi Langsung di Kasir');

        // Simpan info nominal tunai di notes tanpa mengubah struktur database
        $finalNotes = $validated['notes'] ?? null;
        if ($validated['payment_method'] === 'tunai' && $cashReceived !== null) {
            $cashTag = '[CASH:' . (int) $cashReceived . ']';
            $finalNotes = $finalNotes ? ($finalNotes . ' ' . $cashTag) : $cashTag;
        }

        try {
            $order = DB::transaction(function () use ($validated, $subtotal, $deliveryFee, $total, $orderNumber, $cart, $orderUserId, $customerPhone, $customerAddress, $finalNotes) {
                // Kurangi stok setiap menu
                foreach ($cart as $item) {
                    if (!empty($item['id'])) {
                        $menu = Menu::lockForUpdate()->find($item['id']);
                        if (!$menu || $menu->stock < $item['quantity']) {
                            throw new \Exception('Stok menu "' . ($item['name'] ?? 'pilihan') . '" tidak mencukupi (tersisa ' . ($menu->stock ?? 0) . ').');
                        }
                        $menu->decrement('stock', $item['quantity']);
                    }
                }

                $order = Order::create([
                    'order_number'     => $orderNumber,
                    'user_id'          => $orderUserId,
                    'customer_name'    => $validated['customer_name'],
                    'customer_phone'   => $customerPhone,
                    'customer_address' => $customerAddress,
                    'notes'            => $finalNotes,
                    'subtotal'         => $subtotal,
                    'delivery_fee'     => $deliveryFee,
                    'total_price'      => $total,
                    'payment_method'   => $validated['payment_method'],
                    'payment_status'   => 'paid',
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

        return redirect()->route('kasir.struk', $order->id)
            ->with('success', 'Transaksi Kasir berhasil! Struk pembayaran pelanggan siap dicetak.');
    }
}