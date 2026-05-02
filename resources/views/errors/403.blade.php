@extends('layouts.app')
@section('title', 'Akses Terbatas - BekasMarket')
@section('content')

<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-4">
    <div class="relative mb-12">
        <div class="absolute -inset-10 bg-red-50 rounded-full blur-3xl opacity-50 animate-pulse"></div>
        
        <div class="relative w-40 h-40 sm:w-56 sm:h-56 bg-white rounded-[3rem] shadow-2xl flex items-center justify-center transform hover:scale-105 transition-transform duration-500">
            <span class="text-7xl sm:text-9xl font-black text-slate-900 tracking-tighter">403</span>
        </div>
        
        <div class="absolute -bottom-4 -right-4 w-20 h-20 bg-red-600 rounded-3xl shadow-xl flex items-center justify-center transform rotate-12">
            <i data-lucide="shield-off" class="w-10 h-10 text-white"></i>
        </div>
    </div>

    <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-4 uppercase">Area Terlarang!</h2>
    <p class="text-slate-400 text-sm sm:text-base max-w-sm mx-auto leading-relaxed mb-12 font-medium">
        Oops! Akun kamu nggak punya kunci buat masuk ke sini. Hubungi admin kalau kamu merasa ini kesalahan.
    </p>

    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-3 bg-slate-900 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-2xl shadow-slate-200 hover:bg-black transition transform active:scale-95">
             Beranda
        </a>
        <a href="{{ route('chat.index') }}" class="inline-flex items-center justify-center gap-3 bg-white border border-slate-200 text-slate-500 px-10 py-4 rounded-2xl font-black text-sm hover:bg-slate-50 transition transform active:scale-95">
            Lapor Admin
        </a>
    </div>
</div>

@endsection
