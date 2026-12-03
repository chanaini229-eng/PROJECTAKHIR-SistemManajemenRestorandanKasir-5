@extends('layouts.app')
@section('title', 'Laporan Transaksi Semua Pelanggan - Kasir RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Laporan Transaksi & Struk Semua Pengguna</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Total Pemasukan Selesai: <strong class="text-[#e8503a]">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</strong></p>
        </div>
        <button onclick="window.print()" class="no-print px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-print"></i> Cetak Laporan
        </button>
    </div>

    <form method="GET" action="{{ route('kasir.laporan.index') }}" class="no-print bg-white p-4 rounded-2xl border border-slate-100 shadow-sm mb-6 flex flex-wrap items-center gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari invoice atau nama pelanggan..." class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            <select name="status" class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700">
                <option value="semua">Semua Status</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="btn-brand px-5 py-2 rounded-xl text-xs font-bold cursor-pointer">Filter</button>
            @if(request()->hasAny(['cari', 'tanggal', 'status']) && (request('cari') || request('tanggal') || (request('status') && request('status') !== 'semua')))
                <a href="{{ route('kasir.laporan.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold">
                    Reset
                </a>
            @endif
    </form>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 uppercase">
                    <th class="py-3 px-3">Invoice</th>
                    <th class="py-3 px-3">Pelanggan</th>
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">Metode</th>
                    <th class="py-3 px-3">Total</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3 text-right no-print">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                    @php
                        $isSelesai = $order->order_status === 'selesai';
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-3 font-mono font-bold text-slate-800">{{ $order->order_number }}</td>
                        <td class="py-3.5 px-3 font-bold text-slate-800">{{ $order->customer_name }}</td>
                        <td class="py-3.5 px-3 text-slate-500">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="py-3.5 px-3 uppercase font-medium text-slate-700">{{ str_replace('_', ' ', $order->payment_method) }}</td>
                        <td class="py-3.5 px-3 font-bold {{ $isSelesai ? 'text-[#e8503a]' : 'text-slate-400 line-through' }}">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-3">
                            @if($isSelesai)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                    SELESAI
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                                    DIBATALKAN
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-right no-print">
                            <a href="{{ route('kasir.struk', $order) }}" class="btn-brand px-3 py-1.5 rounded-lg text-xs font-bold">
                                <i class="fa-solid fa-receipt"></i> Lihat Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-400">Belum ada transaksi yang selesai atau dibatalkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-6 no-print">{{ $orders->links() }}</div>
    </div>
</div>
@endsection