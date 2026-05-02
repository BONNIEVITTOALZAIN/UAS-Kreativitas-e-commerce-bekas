@extends('layouts.app')
@section('title', 'Masuk ke BekasMarket')
@section('content')

<div class="min-h-[80vh] flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[3rem] border border-slate-200 shadow-2xl p-10 sm:p-12 relative overflow-hidden">
            {{-- Accent --}}
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-50 rounded-full"></div>
            
            <div class="text-center mb-10 relative">
                <div class="w-16 h-16 bg-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl shadow-blue-100 transform rotate-3 hover:rotate-0 transition-transform duration-300">
                    <i data-lucide="lock" class="w-8 h-8 text-white"></i>
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang</h1>
                <p class="text-slate-400 text-sm mt-2 font-medium">Masuk dan temukan barang impianmu.</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl mb-8 text-[11px] font-black uppercase tracking-widest flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="nama@email.com">
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-black text-blue-500 hover:text-blue-700 uppercase tracking-widest tracking-tighter">Lupa?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <i data-lucide="key" class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-300"></i>
                        <input type="password" name="password" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition font-bold text-sm"
                            placeholder="••••••••">
                    </div>
                </div>
                
                <div class="flex items-center gap-3 py-2 px-1">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded-lg flex border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                    <label for="remember" class="text-xs font-bold text-slate-500 cursor-pointer">Ingat Sesi Saya</label>
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-black transition-all transform active:scale-95 flex items-center justify-center gap-3">
                    Ayo Masuk <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </form>

            <div class="mt-10 pt-10 border-t border-slate-50 text-center">
                <p class="text-xs font-bold text-slate-400">
                    Belum punya akun BekasMarket?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 ml-1">Buat Akun Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
