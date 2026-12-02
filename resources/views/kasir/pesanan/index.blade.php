@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan Pelanggan - RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Konfirmasi Pesanan Mandiri Pelanggan</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Verifikasi pembayaran tunai/QRIS dan konfirmasi status pesanan pelanggan.</p>
        </div>

        <form action="{{ route('kasir.pesanan.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input 
                type="text" 
                name="cari" 
                value="{{ request('cari') }}" 
                placeholder="Cari No. Invoice / Pelanggan..." 
                class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#e8503a]"
            >
            <select name="status" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#e8503a]">
                <option value="">Semua Status</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
            <button type="submit" class="btn-brand px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                Filter
            </button>
            @if(request()->hasAny(['cari', 'status']))
                <a href="{{ route('kasir.pesanan.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/60">
                        <th class="py-4 px-4 whitespace-nowrap">Invoice & Waktu</th>
                        <th class="py-4 px-4 whitespace-nowrap">Pelanggan & Meja</th>
                        <th class="py-4 px-4 whitespace-nowrap">Menu Dipesan</th>
                        <th class="py-4 px-4 whitespace-nowrap">Total</th>
                        <th class="py-4 px-4 whitespace-nowrap">Konfirmasi Status & Bayar</th>
                        <th class="py-4 px-4 text-right whitespace-nowrap">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($orders as $order)
                        @php
                            $isFinal = in_array($order->order_status, ['selesai', 'dibatalkan'], true);
                            $badgeClass = match($order->order_status) {
                                'selesai'    => 'bg-emerald-100 text-emerald-700',
                                'dibatalkan' => 'bg-rose-100 text-rose-700',
                                'diproses'   => 'bg-amber-100 text-amber-800',
                                default      => 'bg-slate-100 text-slate-700',
                            };
                            $cleanNotes = trim(preg_replace('/\[CASH:\d+\]/', '', $order->notes ?? ''));
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition {{ $order->order_status === 'dibatalkan' ? 'bg-rose-50/30' : '' }}">
                            <td class="py-4 px-4 align-middle whitespace-nowrap">
                                <p class="font-extrabold text-slate-900 font-mono">{{ $order->order_number }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>

                            <td class="py-4 px-4 align-middle">
                                <p class="font-bold text-slate-800 whitespace-nowrap">
                                    {{ $order->customer_name }}
                                    @if(!empty($order->customer_phone) && $order->customer_phone !== '-')
                                        <span class="font-normal text-slate-400">({{ $order->customer_phone }})</span>
                                    @endif
                                </p>
                                <p class="text-[11px] text-slate-500 mt-0.5 whitespace-nowrap">
                                    @if(is_numeric($order->customer_address))
                                        <span class="inline-flex items-center gap-1 font-semibold text-slate-700">
                                            <i class="fa-solid fa-chair text-[10px] text-[#e8503a]"></i> Meja {{ $order->customer_address }}
                                        </span>
                                    @else
                                        {{ $order->customer_address }}
                                    @endif
                                </p>
                                @if($cleanNotes !== '')
                                    <p class="text-[11px] text-amber-700 italic mt-1">Catatan: {{ $cleanNotes }}</p>
                                @endif
                            </td>

                            <td class="py-4 px-4 align-middle space-y-1">
                                @foreach($order->items as $item)
                                    <p class="text-slate-700 font-medium whitespace-nowrap">• {{ $item->menu_name }} ({{ $item->quantity }}x)</p>
                                @endforeach
                            </td>

                            <td class="py-4 px-4 align-middle whitespace-nowrap">
                                <p class="font-extrabold text-[#e8503a] text-sm">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $order->payment_method }}</p>
                            </td>

                            <td class="py-4 px-4 align-middle whitespace-nowrap">
                                @if($isFinal)
                                    <div class="inline-flex items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Gagal' }}
                                        </span>
                                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-600 capitalize">
                                            {{ $order->order_status }}
                                        </span>
                                    </div>
                                @else
                                    <form action="{{ route('kasir.pesanan.status', $order->id) }}" method="POST" class="inline-flex items-center gap-2 flex-nowrap">
                                        @csrf
                                        @method('PATCH')

                                        <select name="payment_status" class="px-2.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:border-[#e8503a]">
                                            <option value="paid" {{ $order->payment_status !== 'failed' ? 'selected' : '' }}>Lunas</option>
                                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Gagal</option>
                                        </select>

                                        <select name="order_status" class="px-2.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:border-[#e8503a]">
                                            <option value="diproses" {{ $order->order_status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ $order->order_status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="dibatalkan" {{ $order->order_status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>

                                        <button type="submit" class="btn-brand px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer whitespace-nowrap">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <td class="py-4 px-4 align-middle text-right whitespace-nowrap">
                                <a href="{{ route('kasir.struk', $order->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                                    <i class="fa-solid fa-print"></i>
                                    <span>Cetak</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                Belum ada data pesanan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('change', function (e) {
        const form = e.target.closest('form');
        if (!form) return;

        const paymentSelect = form.querySelector('select[name="payment_status"]');
        const orderSelect = form.querySelector('select[name="order_status"]');
        if (!paymentSelect || !orderSelect) return;

        if (e.target === paymentSelect) {
            if (paymentSelect.value === 'failed') {
                orderSelect.value = 'dibatalkan';
            } else if (paymentSelect.value === 'paid' && orderSelect.value === 'dibatalkan') {
                orderSelect.value = 'diproses';
            }
        }

        if (e.target === orderSelect) {
            if (orderSelect.value === 'dibatalkan') {
                paymentSelect.value = 'failed';
            } else if (orderSelect.value === 'diproses' || orderSelect.value === 'selesai') {
                paymentSelect.value = 'paid';
            }
        }
    });
</script>
@endpush