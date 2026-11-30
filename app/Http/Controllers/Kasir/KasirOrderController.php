<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirOrderController extends Controller
{
    public function konfirmasiIndex(Request $request)
    {
        $orders = Order::with(['user', 'items'])
            ->when($request->filled('status'), fn ($q) => $q->where('order_status', $request->status))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->cari . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->cari . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pesanan.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:menunggu,diproses,selesai,dibatalkan',
            'payment_status' => 'required|in:pending,paid,failed',
        ]);

        $oldStatus = $order->order_status;
        $newStatus = $validated['order_status'];

        try {
            DB::transaction(function () use ($order, $validated, $oldStatus, $newStatus) {
                // Jika pesanan dibatalkan (dan sebelumnya belum berstatus dibatalkan), kembalikan stok
                if ($newStatus === 'dibatalkan' && $oldStatus !== 'dibatalkan') {
                    $order->load('items');
                    foreach ($order->items as $item) {
                        if ($item->menu_id) {
                            Menu::where('id', $item->menu_id)->increment('stock', $item->quantity);
                        }
                    }
                }

                // Jika pesanan yang sebelumnya dibatalkan diaktifkan kembali, kurangi stok lagi
                if ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
                    $order->load('items');
                    foreach ($order->items as $item) {
                        if ($item->menu_id) {
                            Menu::where('id', $item->menu_id)->decrement('stock', $item->quantity);
                        }
                    }
                }

                $order->order_status = $newStatus;
                $order->payment_status = ($newStatus === 'dibatalkan' && $validated['payment_status'] === 'pending')
                    ? 'failed'
                    : $validated['payment_status'];
                $order->save();
            });
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }

        $pesan = $newStatus === 'dibatalkan'
            ? "Pesanan {$order->order_number} berhasil DIBATALKAN dan stok menu telah dikembalikan!"
            : "Pesanan {$order->order_number} berhasil diperbarui menjadi " . strtoupper($newStatus) . "!";

        return back()->with('success', $pesan);
    }

    public function laporan(Request $request)
    {
        $orders = Order::with(['user', 'items'])
            ->when($request->filled('cari'), function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->cari . '%')
                  ->orWhere('customer_name', 'like', '%' . $request->cari . '%');
            })
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('created_at', $request->tanggal))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalOmzet = Order::where('payment_status', 'paid')
            ->where('order_status', '!=', 'dibatalkan')
            ->sum('total_price');

        return view('kasir.laporan.index', compact('orders', 'totalOmzet'));
    }

    public function struk(Order $order)
    {
        $order->load(['items', 'user']);
        return view('kasir.struk', compact('order'));
    }

    public function blokirKelolaPengguna()
    {
        abort(403, 'Akses Ditolak: Role Kasir tidak diperbolehkan mengubah atau menghapus identitas pengguna.');
    }
}