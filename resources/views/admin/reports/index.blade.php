@extends('layouts.app')
@section('title', 'Laporan Transaksi Pelanggan - Admin RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Kop Khusus Saat Dicetak -->
    <div class="hidden print:block border-b-2 border-slate-800 pb-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">RasaKita — Laporan Transaksi Pelanggan</h1>
                <p class="text-xs text-slate-600 mt-0.5">Jl. Telang, Bangkalan • Telp: 0881-6652-6243</p>
            </div>
            <div class="text-right text-xs text-slate-600">
                <p>Tanggal Cetak: {{ now()->format('d M Y, H:i') }} WIB</p>
                <p>Dicetak oleh: {{ auth()->user()->name }}</p>
            </div>
        </div>
    </div>

    <!-- Header Section + Live Search + Filter Status Bayar + Tombol Cetak -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Laporan Transaksi Pelanggan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau riwayat pesanan dan pembayaran tiap pelanggan secara real-time.</p>
        </div>

        <div class="no-print flex flex-wrap items-center gap-2.5">
            <!-- Live Search -->
            <form onsubmit="event.preventDefault(); filterReports();" class="flex items-center gap-2">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        type="text" 
                        id="searchReportInput"
                        oninput="filterReports()"
                        placeholder="Cari invoice, pelanggan, menu..." 
                        class="pl-9 pr-4 py-2.5 w-56 sm:w-64 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#e8503a] shadow-2xs"
                    >
                </div>
                <button 
                    type="button" 
                    id="resetReportSearchBtn" 
                    onclick="resetReportSearch()" 
                    class="hidden px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer"
                >
                    Reset
                </button>
            </form>

            <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <select name="payment_status" onchange="this.form.submit()" class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-[#e8503a] shadow-2xs">
                    <option value="semua">Semua Status Bayar</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Gagal (Failed)</option>
                </select>
            </form>

            <button 
                type="button" 
                onclick="window.print()" 
                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold flex items-center gap-2 shadow-sm transition cursor-pointer"
            >
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs text-slate-400 font-semibold">Total Pendapatan (Lunas)</p>
            <p class="text-2xl font-extrabold text-[#e8503a] mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs text-slate-400 font-semibold">Jumlah Transaksi</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalOrders }} Pesanan</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs text-slate-400 font-semibold">Belum Lunas (Pending)</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingOrders }} Pesanan</p>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[11px] uppercase text-slate-400 bg-slate-50">
                    <th class="py-3.5 px-5">No. Order</th>
                    <th class="py-3.5 px-5">Pelanggan & Email</th>
                    <th class="py-3.5 px-5">Menu Dipesan</th>
                    <th class="py-3.5 px-5">Total</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="no-print py-3.5 px-5 text-right">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($orders as $order)
                    @php
                        $itemsText = $order->items->pluck('menu_name')->implode(' ');
                        $reportSearchIndex = strtolower($order->order_number . ' ' . $order->customer_name . ' ' . ($order->user->email ?? 'walk-in') . ' ' . $itemsText . ' ' . $order->payment_status);
                        $badgeStyle = match($order->payment_status) {
                            'paid'   => 'bg-emerald-100 text-emerald-700',
                            'failed' => 'bg-rose-100 text-rose-700',
                            default  => 'bg-amber-100 text-amber-700',
                        };
                    @endphp
                    <tr data-report-search="{{ $reportSearchIndex }}" class="report-row hover:bg-slate-50/70">
                        <td class="py-4 px-5 font-bold text-slate-800">
                            {{ $order->order_number }}
                            <div class="text-[10px] text-slate-400 font-normal">{{ $order->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td class="py-4 px-5">
                            <p class="font-bold text-slate-800">{{ $order->customer_name }}</p>
                            <p class="text-[11px] text-slate-400">{{ $order->user->email ?? 'Walk-In' }}</p>
                        </td>
                        <td class="py-4 px-5 text-slate-600">
                            @foreach($order->items as $item)
                                <div>{{ $item->quantity }}x {{ $item->menu_name }}</div>
                            @endforeach
                        </td>
                        <td class="py-4 px-5 font-extrabold text-[#e8503a]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $badgeStyle }}">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </td>
                        <td class="no-print py-4 px-5 text-right">
                            <a href="{{ route('order.receipt', $order->id) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-orange-50 text-slate-700 hover:text-[#e8503a] font-bold transition">
                                Lihat Struk
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">Belum ada transaksi ditemukan.</td>
                    </tr>
                @endforelse

                <!-- State Kosong saat Hasil Live Search Tidak Ditemukan -->
                <tr id="emptyReportSearch" class="hidden">
                    <td colspan="6" class="py-10 text-center text-slate-400">Tidak ada transaksi yang sesuai dengan pencarian.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="no-print mt-6">{{ $orders->links() }}</div>
</div>

<script>
    function filterReports() {
        const searchInput = document.getElementById('searchReportInput');
        const resetBtn = document.getElementById('resetReportSearchBtn');
        const emptyRow = document.getElementById('emptyReportSearch');
        const rows = document.querySelectorAll('.report-row');

        const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.dataset.reportSearch || '';
            if (text.includes(keyword)) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        if (resetBtn) {
            if (keyword !== '') {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
        }

        if (emptyRow && rows.length > 0) {
            if (visibleCount === 0) {
                emptyRow.classList.remove('hidden');
            } else {
                emptyRow.classList.add('hidden');
            }
        }
    }

    function resetReportSearch() {
        const searchInput = document.getElementById('searchReportInput');
        if (searchInput) searchInput.value = '';
        filterReports();
    }
</script>
@endsection