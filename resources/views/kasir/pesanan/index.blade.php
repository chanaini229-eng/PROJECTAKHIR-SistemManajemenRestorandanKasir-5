@extends('layouts.app')
@section('title', 'Konfirmasi Pesanan Pelanggan - Kasir RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Konfirmasi Pesanan Mandiri Pelanggan</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Verifikasi pembayaran tunai/QRIS dan konfirmasi status pesanan pelanggan.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-5 whitespace-nowrap">Invoice & Waktu</th>
                        <th class="py-4 px-4">Pelanggan & Alamat/Meja</th>
                        <th class="py-4 px-4">Menu Dipesan</th>
                        <th class="py-4 px-4 whitespace-nowrap">Total</th>
                        <th class="py-4 px-4 whitespace-nowrap">Konfirmasi Status & Bayar</th>
                        <th class="py-4 px-5 text-right whitespace-nowrap">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 align-middle">
                    @forelse($orders as $order)
                        <tr class="transition-colors {{ $order->order_status === 'dibatalkan' ? 'bg-rose-50/40' : 'hover:bg-slate-50/70' }}">
                            <!-- Invoice & Waktu -->
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="font-mono font-bold text-slate-900 block">{{ $order->order_number }}</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                <div class="mt-1.5">
                                    @if($order->order_status === 'dibatalkan')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 uppercase">Dibatalkan</span>
                                    @elseif($order->order_status === 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 uppercase">Selesai</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700 uppercase">{{ $order->order_status }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Pelanggan & Alamat -->
                            <td class="py-4 px-4 min-w-[190px] max-w-[230px]">
                                <span class="font-bold text-slate-800 block leading-snug">
                                    {{ $order->customer_name }}
                                    @if($order->customer_phone && $order->customer_phone !== '-')
                                        <span class="font-normal text-slate-500">({{ $order->customer_phone }})</span>
                                    @endif
                                </span>
                                <span class="text-[11px] text-slate-500 block mt-0.5 leading-relaxed">{{ $order->customer_address }}</span>
                            </td>

                            <!-- Menu Dipesan -->
                            <td class="py-4 px-4 min-w-[160px] max-w-[210px]">
                                <div class="space-y-1 text-slate-700">
                                    @foreach($order->items as $item)
                                        <div class="leading-snug">• {{ $item->menu_name }} <span class="font-semibold text-slate-500">({{ $item->quantity }}x)</span></div>
                                    @endforeach
                                </div>
                            </td>

                            <!-- Total -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="font-extrabold text-sm text-[#e8503a] block">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wide mt-0.5 block">{{ str_replace('_', ' ', $order->payment_method) }}</span>
                            </td>

                            <!-- Konfirmasi Status & Bayar -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <form action="{{ route('kasir.pesanan.status', $order->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="payment_status" class="px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#e8503a]">
                                        <option value="pending" @selected($order->payment_status === 'pending')>Belum Lunas</option>
                                        <option value="paid" @selected($order->payment_status === 'paid')>Lunas (Paid)</option>
                                        <option value="failed" @selected($order->payment_status === 'failed')>Gagal</option>
                                    </select>
                                    <select name="order_status" class="px-2.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#e8503a]">
                                        <option value="diproses" @selected($order->order_status === 'diproses')>Diproses</option>
                                        <option value="selesai" @selected($order->order_status === 'selesai')>Selesai</option>
                                        <option value="dibatalkan" @selected($order->order_status === 'dibatalkan')>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="btn-brand px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs">
                                        Konfirmasi
                                    </button>
                                </form>
                            </td>

                            <!-- Struk -->
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('kasir.struk', $order->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-xs">
                                    <i class="fa-solid fa-print text-[11px]"></i>
                                    <span>Cetak</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                Belum ada data pesanan pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection