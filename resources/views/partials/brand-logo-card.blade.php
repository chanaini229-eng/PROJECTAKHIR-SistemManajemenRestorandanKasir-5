@php
    $frameClass = $frameClass ?? 'rounded-2xl shadow-md h-64 sm:h-72';
@endphp
<div class="overflow-hidden border border-[#ffdcd6] bg-gradient-to-br from-[#fff1ee] via-white to-[#ffe4de] w-full flex flex-col items-center justify-center p-6 text-center group select-none relative {{ $frameClass }}">
    <div class="absolute w-44 h-44 rounded-full bg-[#e8503a]/10 blur-2xl pointer-events-none"></div>
    <div class="relative z-10 flex flex-col items-center transform group-hover:scale-105 transition-transform duration-500">
        <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center border border-orange-200/70 shadow-sm mb-3">
            <i class="fa-solid fa-kitchen-set text-3xl text-[#e8503a]"></i>
        </div>
        <div class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-none">
            <span class="text-slate-900">Rasa</span><span class="text-[#e8503a]">Kita</span>
        </div>
        <div class="w-12 h-1 bg-[#e8503a] rounded-full my-3"></div>
        <p class="text-[11px] font-semibold tracking-[0.18em] uppercase text-slate-500">
            Pusat Makanan &bull; Nikmati Rasanya
        </p>
    </div>
</div>
