@extends('layouts.app')
@section('title', 'Profil Saya - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto py-6 sm:py-12">
    <div class="mb-10 px-2 flex items-center justify-between">
        <div class="min-w-0">
             <h1 class="text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                Pengaturan Akun
            </h1>
            <p class="text-slate-500 text-sm mt-1">Kelola identitas dan privasi keamanan Anda.</p>
        </div>
        <div class="hidden sm:block w-16 h-16 bg-blue-50 rounded-3xl flex items-center justify-center">
            <i data-lucide="user-cog" class="w-8 h-8 text-blue-600"></i>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-100 text-green-600 p-5 rounded-3xl mb-8 text-xs font-black uppercase tracking-widest flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Main Profile Card --}}
    <div class="bg-white rounded-[3rem] border border-slate-200 shadow-xl overflow-hidden mb-10">
        <div class="p-8 sm:p-12">
            <div class="flex flex-col sm:flex-row items-center gap-6 mb-12 pb-10 border-b border-slate-50 text-center sm:text-left">
                <div class="w-24 h-24 rounded-[2rem] bg-blue-600 flex items-center justify-center text-white font-black text-4xl shadow-2xl shadow-blue-100">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="font-black text-slate-900 text-2xl tracking-tight mb-1">{{ $user->name }}</p>
                    <p class="text-slate-400 font-bold text-sm mb-3">{{ $user->email }}</p>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-50 border border-slate-200 rounded-full text-[9px] font-black text-slate-500 uppercase tracking-widest">
                        <i data-lucide="{{ $user->role === 'admin' ? 'shield-check' : ($user->role === 'penjual' ? 'store' : 'user') }}" class="w-3 h-3"></i>
                        Role: {{ $user->role }}
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-8">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full sm:w-fit bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-95">
                        Update Informasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Password Card --}}
    <div class="bg-white rounded-[3rem] border border-slate-200 shadow-xl overflow-hidden mb-20 animate-in fade-in slide-in-from-bottom-4 duration-500">
        <div class="p-8 sm:p-12">
            <h2 class="text-xl font-black text-slate-900 tracking-tight mb-8 flex items-center gap-3">
                <i data-lucide="lock" class="w-6 h-6 text-slate-400"></i> Keamanan Akun
            </h2>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-8">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Password Saat Ini</label>
                    <input type="password" name="current_password" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition"
                        placeholder="••••••••">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password Baru</label>
                        <input type="password" name="password" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition"
                            placeholder="Minimal 8 karakter">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Konfirmasi Baru</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition"
                            placeholder="••••••••">
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full sm:w-fit bg-slate-900 text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest shadow-xl shadow-slate-200 hover:bg-black transition transform active:scale-95">
                        Ganti Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
