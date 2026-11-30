@extends('layouts.app')

@section('title', 'Masuk Akun - RasaKita')

@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">

    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl p-6 sm:p-8 space-y-6">
        
        <!-- Header -->
        <div class="text-center space-y-1">
            <div class="w-12 h-12 rounded-2xl bg-[#fff1ee] text-[#e8503a] flex items-center justify-center mx-auto mb-2 text-2xl">
                <i class="fa-solid fa-kitchen-set"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Masuk ke Rasa<span class="text-[#e8503a]">Kita</span></h1>
            <p class="text-xs text-slate-500">Pesan makanan favorit dan pantau riwayat transaksi Anda</p>
        </div>



        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                <input 
                    type="email" 
                    name="email" 
                    required 
                    value="{{ old('email') }}" 
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" 
                    placeholder="nama@email.com"
                >
                @error('email')
                    <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    value="" 
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" 
                    placeholder="••••••••"
                >
                @error('password')
                    <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#e8503a] focus:ring-[#e8503a]">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="btn-brand w-full py-3 rounded-xl text-xs sm:text-sm font-bold tracking-wide shadow-md flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                <span>Masuk Sekarang</span>
            </button>
        </form>

        <div class="text-center pt-2 border-t border-slate-100 text-xs text-slate-500">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-bold text-[#e8503a] hover:underline">Daftar Akun Baru</a>
        </div>

    </div>

</div>
@endsection
