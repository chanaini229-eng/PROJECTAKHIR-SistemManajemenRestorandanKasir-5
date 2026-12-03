@extends('layouts.app')
@section('title', 'Mode Kasir - RasaKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">
            Kasir & Pemesanan Langsung
        </h1>
        <p class="text-xs text-slate-500 mt-1">Pilih menu untuk pelanggan, masukkan nomor meja, hitung kembalian tunai, dan cetak struk pembayaran.</p>
    </div>

    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-medium">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Daftar Menu -->
        <div class="lg:col-span-7 space-y-4">
            <!-- Bar Pencarian Instan Menu POS -->
            <div class="bg-white p-3.5 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-2">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input 
                        type="text" 
                        id="searchPosMenuInput" 
                        oninput="filterPosMenus()" 
                        placeholder="Cari menu cepat..." 
                        class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-[#e8503a]"
                    >
                </div>
                <button 
                    type="button" 
                    id="resetPosMenuSearchBtn" 
                    onclick="resetPosMenuSearch()" 
                    class="hidden px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer"
                >
                    Reset
                </button>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                @foreach($menus as $menu)
                    @php
                        $inCartQty = $cart[$menu->id]['quantity'] ?? 0;
                        $currentStock = (int) ($menu->stock ?? 0);
                        $posMenuSearchIndex = mb_strtolower($menu->name);
                    @endphp
                    <div 
                        data-pos-menu-search="{{ $posMenuSearchIndex }}"
                        class="pos-menu-card bg-white rounded-2xl border border-slate-100 shadow-sm p-3 flex flex-col justify-between {{ $currentStock <= 0 ? 'opacity-65' : '' }}"
                    >
                        <div>
                            <div class="relative">
                                <img src="{{ $menu->image }}" alt="{{ $menu->name }}" class="w-full h-28 object-cover rounded-xl mb-2">
                                <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $currentStock <= 0 ? 'bg-rose-600 text-white' : 'bg-slate-900/80 text-white' }}">
                                    {{ $currentStock <= 0 ? 'Stok Habis' : 'Stok: ' . $currentStock }}
                                </span>
                            </div>
                            <h3 class="text-xs font-bold text-slate-800 line-clamp-1">{{ $menu->name }}</h3>
                            <p class="text-xs font-extrabold text-[#e8503a] mt-0.5">{{ $menu->formatted_price }}</p>
                        </div>

                        @if($currentStock <= 0)
                            <button type="button" disabled class="mt-2 w-full bg-slate-200 text-slate-500 py-2 rounded-xl text-[11px] font-bold cursor-not-allowed">
                                Stok Habis
                            </button>
                        @elseif($inCartQty >= $currentStock)
                            <button type="button" disabled class="mt-2 w-full bg-amber-100 text-amber-700 py-2 rounded-xl text-[11px] font-bold cursor-not-allowed">
                                Maks. Stok ({{ $currentStock }})
                            </button>
                        @else
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-2">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full btn-brand py-2 rounded-xl text-[11px] font-bold cursor-pointer">
                                    + Tambah
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach

                <div id="emptyPosMenuSearch" class="hidden col-span-full bg-white rounded-2xl border border-slate-100 p-10 text-center text-slate-400 text-xs">
                    Menu tidak ditemukan.
                </div>
            </div>
        </div>

        <!-- Panel Transaksi Kasir -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4 sticky top-24">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-extrabold text-slate-900">Keranjang Kasir</h2>
                    @if(!empty($cart))
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                                Kosongkan
                            </button>
                        </form>
                    @endif
                </div>

                @php
                    $subtotal = 0;
                    $hasDeletedOrEmptyStock = false;
                @endphp
                @forelse($cart as $id => $item)
                    @php
                        $menuId = $item['id'] ?? $id;
                        $dbMenu = $menus->firstWhere('id', $menuId) ?? \App\Models\Menu::find($menuId);
                        $isInvalidItem = !$dbMenu || ($dbMenu->stock ?? 0) <= 0 || ($dbMenu->stock ?? 0) < $item['quantity'];
                        if ($isInvalidItem) {
                            $hasDeletedOrEmptyStock = true;
                        }
                        $itemPrice = $dbMenu ? $dbMenu->price : $item['price'];
                        $subtotal += $itemPrice * $item['quantity'];
                    @endphp
                    <div class="flex items-center justify-between text-xs border-b border-slate-50 pb-2.5 {{ $isInvalidItem ? 'bg-rose-50/70 p-2 rounded-xl' : '' }}">
                        <div class="pr-2">
                            <p class="font-bold text-slate-800">{{ $dbMenu ? $dbMenu->name : $item['name'] }}</p>
                            <p class="text-slate-400">{{ $item['quantity'] }} x Rp {{ number_format($itemPrice, 0, ',', '.') }}</p>
                            @if(!$dbMenu)
                                <span class="text-[10px] font-bold text-rose-600">Menu sudah dihapus oleh Admin!</span>
                            @elseif(($dbMenu->stock ?? 0) <= 0)
                                <span class="text-[10px] font-bold text-rose-600">Stok menu sudah habis (0)!</span>
                            @elseif(($dbMenu->stock ?? 0) < $item['quantity'])
                                <span class="text-[10px] font-bold text-rose-600">Stok tidak cukup (tersisa {{ $dbMenu->stock }})!</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-800">Rp {{ number_format($itemPrice * $item['quantity'], 0, ',', '.') }}</span>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $menuId }}">
                                <button type="submit" class="text-rose-500 hover:text-rose-700 px-1.5 py-0.5 rounded cursor-pointer" title="Hapus item">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-4 text-center">Belum ada item dipilih.</p>
                @endforelse

                <form action="{{ route('kasir.pos.store') }}" method="POST" id="pos-checkout-form" onsubmit="return handlePosSubmit(event, {{ $subtotal }})" class="space-y-3 pt-2">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Akun Pelanggan</label>
                        <select name="target_user_id" id="pos_user" onchange="fillCustomer(this)" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                            <option value="" data-name="Pelanggan Umum (Walk-In)">Pelanggan Umum (Walk-In)</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" data-name="{{ $c->name }}" data-phone="{{ $c->phone }}">
                                    {{ $c->name }} ({{ $c->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pelanggan *</label>
                            <input type="text" name="customer_name" id="pos_name" value="{{ old('customer_name', 'Pelanggan Umum (Walk-In)') }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">No. Meja</label>
                            <input 
                                type="number" 
                                name="customer_address" 
                                id="pos_table"
                                min="1" 
                                step="1"
                                inputmode="numeric"
                                value="{{ old('customer_address') }}"
                                placeholder="Kosong = Take Away"
                                onkeydown="if(['-', '+', 'e', 'E', '.', ','].includes(event.key)) event.preventDefault();"
                                oninput="this.value = this.value.replace(/[^0-9]/g, ''); if (this.value !== '' && parseInt(this.value) < 1) this.value = '';"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs"
                            >
                        </div>
                    </div>
                        <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Bayar</label>
                            <select name="payment_method" id="payment_method" onchange="validatePosPayment({{ $subtotal }})" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                                <option value="tunai">Tunai (Cash)</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer_bank">Transfer Bank</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Uang Diterima (Rp)</label>
                            <input type="number" name="cash_received" id="cash_received" min="0" oninput="validatePosPayment({{ $subtotal }})" placeholder="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed">
                        </div>
                    </div>

                    <div class="bg-slate-50 p-3 rounded-2xl text-xs space-y-1">
                        <div class="flex justify-between font-bold text-slate-800">
                            <span>Total Tagihan</span>
                            <span class="text-[#e8503a]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-emerald-700" id="change_row">
                            <span>Kembalian</span>
                            <span id="cash_change">Rp 0</span>
                        </div>
                    </div>

                    <p id="pos_error_msg" class="hidden text-[11px] font-bold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl px-3 py-2"></p>

                    <button
                        type="submit"
                        id="btn_submit_pos"
                        {{ (empty($cart) || $hasDeletedOrEmptyStock) ? 'disabled' : '' }}
                        class="w-full btn-brand py-3 rounded-xl text-xs font-bold disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Proses Pembayaran & Cetak Struk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const isCartEmpty = {{ empty($cart) ? 'true' : 'false' }};
    const hasInvalidItem = {{ $hasDeletedOrEmptyStock ? 'true' : 'false' }};

    function filterPosMenus() {
        const searchInput = document.getElementById('searchPosMenuInput');
        const resetBtn = document.getElementById('resetPosMenuSearchBtn');
        const emptyState = document.getElementById('emptyPosMenuSearch');
        const cards = document.querySelectorAll('.pos-menu-card');

        const keyword = window.normalizeMenuKeyword(searchInput ? searchInput.value : '');
        let visibleCount = 0;

        cards.forEach(card => {
            const text = card.dataset.posMenuSearch || '';
            if (window.matchesMenuName(text, keyword)) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (resetBtn) {
            if (keyword !== '') {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }
        }

        if (emptyState && cards.length > 0) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    }

    function resetPosMenuSearch() {
        const searchInput = document.getElementById('searchPosMenuInput');
        if (searchInput) searchInput.value = '';
        filterPosMenus();
    }

    function fillCustomer(sel) {
        const opt = sel.options[sel.selectedIndex];
        document.getElementById('pos_name').value = opt.getAttribute('data-name') || 'Pelanggan Umum (Walk-In)';
    }

    function validatePosPayment(total) {
        const method = document.getElementById('payment_method').value;
        const cashInput = document.getElementById('cash_received');
        const changeEl = document.getElementById('cash_change');
        const changeRow = document.getElementById('change_row');
        const errorEl = document.getElementById('pos_error_msg');
        const submitBtn = document.getElementById('btn_submit_pos');

        if (method !== 'tunai') {
            cashInput.value = '';
            cashInput.disabled = true;
            cashInput.placeholder = 'Otomatis Lunas';
        } else {
            cashInput.disabled = false;
            cashInput.placeholder = 'Masukkan nominal tunai';
        }

        if (isCartEmpty) {
            submitBtn.disabled = true;
            return false;
        }

        if (hasInvalidItem) {
            errorEl.innerText = 'Terdapat menu yang stoknya habis atau sudah dihapus Admin. Hapus item tersebut terlebih dahulu!';
            errorEl.classList.remove('hidden');
            submitBtn.disabled = true;
            return false;
        }

        if (method === 'tunai') {
            const rawVal = cashInput.value.trim();
            const paid = rawVal === '' ? NaN : Number(rawVal);

            if (isNaN(paid) || paid < 0 || paid < total) {
                const kurang = isNaN(paid) ? total : (total - paid);
                changeRow.classList.remove('text-emerald-700');
                changeRow.classList.add('text-rose-600');
                changeEl.innerText = isNaN(paid) ? '- Rp ' + total.toLocaleString('id-ID') : 'Kurang Rp ' + kurang.toLocaleString('id-ID');
                errorEl.innerText = 'Uang tunai tidak boleh kosong, minus, atau kurang dari total tagihan (Rp ' + total.toLocaleString('id-ID') + ')!';
                errorEl.classList.remove('hidden');
                submitBtn.disabled = true;
                return false;
            }

            const diff = paid - total;
            changeRow.classList.remove('text-rose-600');
            changeRow.classList.add('text-emerald-700');
            changeEl.innerText = 'Rp ' + diff.toLocaleString('id-ID');
            errorEl.classList.add('hidden');
            submitBtn.disabled = false;
            return true;
        } else {
            changeRow.classList.remove('text-rose-600');
            changeRow.classList.add('text-emerald-700');
            changeEl.innerText = 'Rp 0 (Non-Tunai)';
            errorEl.classList.add('hidden');
            submitBtn.disabled = false;
            return true;
        }
    }

    function handlePosSubmit(event, total) {
        if (!validatePosPayment(total)) {
            event.preventDefault();
            return false;
        }
        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        validatePosPayment({{ $subtotal }});
    });
</script>
@endsection