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
                $keyword = '%' . strtolower(trim($request->cari)) . '%';
                $q->where(function ($sub) use ($keyword) {
                    $sub->whereRaw('LOWER(order_number) LIKE ?', [$keyword])
                        ->orWhereRaw('LOWER(customer_name) LIKE ?', [$keyword]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pesanan.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        // Blokir perubahan jika status pesanan sudah final (Selesai atau Dibatalkan)
        if (in_array($order->order_status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'order_status'   => 'nullable|in:diproses,selesai,dibatalkan',
            'payment_status' => 'required|in:paid,failed',
            'uang_bayar'     => 'nullable|numeric',
        ]);

        // Validasi pembayaran minus / kurang dari total harga tidak bisa diproses
        if ($request->filled('uang_bayar')) {
            $uangBayar = (float) $request->uang_bayar;
            if ($uangBayar < 0 || $uangBayar < (float) $order->total_price) {
                return back()->with('error', 'Pembayaran gagal: Uang bayar kurang dari total tagihan (Rp ' . number_format($order->total_price, 0, ',', '.') . ') atau bernilai minus.');
            }
        }

        $oldStatus = $order->order_status;
        $newPayment = $validated['payment_status'];

        // Aturan sinkronisasi yang konsisten:
        // 1. Jika pembayaran Gagal ATAU status pesanan Dibatalkan -> keduanya wajib Gagal & Dibatalkan
        if ($newPayment === 'failed' || ($validated['order_status'] ?? null) === 'dibatalkan') {
            $newStatus = 'dibatalkan';
            $newPayment = 'failed';
        } else {
            // 2. Jika dikonfirmasi Lunas -> pembayaran Lunas (paid) dan pesanan Selesai
            $newStatus = $validated['order_status'] ?? 'selesai';
            $newPayment = 'paid';
        }

        try {
            DB::transaction(function () use ($order, $oldStatus, $newStatus, $newPayment) {
                // Jika pesanan dibatalkan (sebelumnya belum dibatalkan), kembalikan stok menu
                if ($newStatus === 'dibatalkan' && $oldStatus !== 'dibatalkan') {
                    $order->load('items');
                    foreach ($order->items as $item) {
                        if ($item->menu_id) {
                            Menu::where('id', $item->menu_id)->increment('stock', $item->quantity);
                        }
                    }
                }

                $order->order_status = $newStatus;
                $order->payment_status = $newPayment;
                $order->save();
            });
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }

        $labelBayar = $newPayment === 'paid' ? 'LUNAS' : 'GAGAL';

        $labelStatus = match ($newStatus) {
            'selesai'    => 'SELESAI',
            'dibatalkan' => 'DIBATALKAN',
            'diproses'   => 'DIPROSES',
        };

        $pesan = $newStatus === 'dibatalkan'
            ? "Pesanan {$order->order_number} DIBATALKAN (Pembayaran: {$labelBayar}) dan stok menu telah dikembalikan!"
            : "Pesanan {$order->order_number} diperbarui menjadi {$labelStatus} (Pembayaran: {$labelBayar})!";

        return back()->with('success', $pesan);
    }

    public function laporan(Request $request)
        {
            $orders = Order::with(['user', 'items'])
                ->whereIn('order_status', ['selesai', 'dibatalkan'])
                ->when($request->filled('status') && $request->status !== 'semua', function ($q) use ($request) {
                    $q->where('order_status', $request->status);
                })
                ->when($request->filled('cari'), function ($q) use ($request) {
                    $keyword = '%' . strtolower(trim($request->cari)) . '%';
                    $q->where(function ($sub) use ($keyword) {
                        $sub->whereRaw('LOWER(order_number) LIKE ?', [$keyword])
                            ->orWhereRaw('LOWER(customer_name) LIKE ?', [$keyword]);
                    });
                })
                ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('created_at', $request->tanggal))
                ->latest()
                ->paginate(15)
                ->withQueryString();

            $totalOmzet = Order::where('order_status', 'selesai')->sum('total_price');

            return view('kasir.laporan.index', compact('orders', 'totalOmzet'));
        }
    
    public function struk(Order $order)
    {
        $order->load(['items', 'user']);
        return view('pelanggan.receipt', compact('order'));
    }

    public function blokirKelolaPengguna()
    {
        abort(403, 'Akses Ditolak: Role Kasir tidak diperbolehkan mengubah atau menghapus identitas pengguna.');
    }
}