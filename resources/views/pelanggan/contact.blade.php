@extends('layouts.app')

@section('title', 'Kontak Kami - RasaKita')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">

    <div class="text-center max-w-2xl mx-auto mb-12">
        <div class="inline-block px-3 py-1 rounded-full bg-orange-100 text-[#e8503a] text-xs font-bold uppercase tracking-wider mb-3">
            Hubungi Kami
        </div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            Kami Selalu Siap Membantu Anda
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2">
            Punya pertanyaan mengenai pesanan, menu, atau kerja sama? Hubungi kami melalui informasi kontak di bawah ini.
        </p>
    </div>

    <!-- Contact Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Alamat Restoran</h3>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Jl. Telang, Bangkalan
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Customer Support (WhatsApp)</h3>
                <p class="text-xs text-slate-500 mt-1">
                    0881-6652-6243
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col items-center text-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Jam Operasional</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Senin - Minggu: 09:00 - 22:00 WIB
                </p>
            </div>
        </div>
    </div>

</div>
@endsection