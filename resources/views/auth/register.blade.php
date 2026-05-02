@extends('layouts.app')
@section('title', 'Daftar Akun BekasMarket')
@section('content')

<div class="min-h-[80vh] flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[3rem] border border-slate-200 shadow-2xl p-10 sm:p-12 relative overflow-hidden">
            {{-- Accent --}}
            <div class="absolute -top-12 -left-12 w-32 h-32 bg-blue-50 rounded-full"></div>
            
            <div class="text-center mb-10 relative">
                <div class="w-16 h-16 bg-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-100 transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                    <i data-lucide="user-plus" class="w-8 h-8 text-white"></i>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Buat Akun Baru</h1>
                <p class="text-slate-400 text-sm mt-2 font-medium">Lengkapi data untuk bergabung ke komunitas.</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl mb-8 text-[11px] font-black uppercase tracking-widest leading-relaxed">
                <ul class="list-disc list-inside opacity-90">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="Contoh: Budi Santoso">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Kata Sandi</label>
                        <input type="password" name="password" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="••••••••">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Ulangi</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 ml-1">Tujuan Bergabung</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="relative group cursor-pointer">
                            <input type="radio" name="role" value="pembeli" class="peer sr-only" {{ old('role', 'pembeli') == 'pembeli' ? 'checked' : '' }}>
                            <div class="bg-white border-2 border-slate-100 rounded-3xl p-5 text-center peer-checked:border-blue-500 peer-checked:bg-blue-50/50 peer-checked:shadow-lg peer-checked:shadow-blue-50 transition-all duration-300">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                                    <i data-lucide="shopping-cart" class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"></i>
                                </div>
                                <div class="font-black text-slate-900 text-[10px] uppercase tracking-widest">Pembeli</div>
                            </div>
                        </label>
                        <label class="relative group cursor-pointer">
                            <input type="radio" name="role" value="penjual" class="peer sr-only" {{ old('role') == 'penjual' ? 'checked' : '' }}>
                            <div class="bg-white border-2 border-slate-100 rounded-3xl p-5 text-center peer-checked:border-blue-500 peer-checked:bg-blue-50/50 peer-checked:shadow-lg peer-checked:shadow-blue-50 transition-all duration-300">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                                    <i data-lucide="store" class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition"></i>
                                </div>
                                <div class="font-black text-slate-900 text-[10px] uppercase tracking-widest">Penjual</div>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-blue-100 hover:bg-blue-700 transition-all transform active:scale-95 flex items-center justify-center gap-3">
                    Daftar Sekarang <i data-lucide="user-plus" class="w-5 h-5"></i>
                </button>
            </form>

            <div class="mt-10 pt-10 border-t border-slate-50 text-center">
                <p class="text-xs font-bold text-slate-400">
                    Sudah jadi member?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 ml-1">Masuk Saja</a>
                </p>
                <div class="mt-8 bg-slate-50 rounded-[2rem] p-6 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Mau Cari Cuan Extra?</p>
                    <a href="{{ route('register.kurir') }}" class="inline-flex items-center gap-2 text-blue-600 font-black text-xs hover:gap-3 transition-all uppercase tracking-tighter">
                        Gabung Mitra Kurir <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
