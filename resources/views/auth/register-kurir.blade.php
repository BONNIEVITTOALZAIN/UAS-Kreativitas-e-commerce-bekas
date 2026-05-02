@extends('layouts.app')
@section('title', 'Gabung Mitra Kurir - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto py-12 px-4">
    <div class="bg-white rounded-[3.5rem] border border-slate-200 shadow-2xl overflow-hidden relative">
        {{-- Accent Decoration --}}
        <div class="absolute -top-12 -right-12 w-48 h-48 bg-blue-50 rounded-full"></div>
        
        <div class="p-8 sm:p-14 relative">
            <div class="text-center mb-12">
                <div class="w-20 h-20 bg-blue-600 rounded-[2rem] flex items-center justify-center mx-auto mb-6 shadow-2xl shadow-blue-100 transform -rotate-3 hover:rotate-0 transition-all duration-500">
                    <i data-lucide="truck" class="w-10 h-10 text-white"></i>
                </div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">Gabung Mitra Kurir</h1>
                <p class="text-slate-400 mt-3 font-medium max-w-sm mx-auto">Jadilah pahlawan pengiriman dan dapatkan penghasilan tambahan setiap hari.</p>
            </div>

            <form method="POST" action="{{ route('register.kurir') }}" class="space-y-8">
                @csrf
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    {{-- Nama Lengkap --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap (KTP)</label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="Nama Sesuai Identitas">
                        @error('name') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email Aktif</label>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="email@kurir.com">
                        @error('email') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Atur Kata Sandi</label>
                        <input type="password" name="password" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="••••••••">
                    </div>

                    {{-- Confirm Password --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Konfirmasi Sandi</label>
                        <input type="password" name="password_confirmation" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="••••••••">
                    </div>

                    {{-- Nomor KTP --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor KTP (NIK)</label>
                        <input type="text" name="ktp_number" value="{{ old('ktp_number') }}" maxlength="16" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-black tracking-widest text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="16 Digit NIK">
                        @error('ktp_number') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nomor HP --}}
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="08xxxxxxxxxx">
                        @error('phone') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nomor Kendaraan --}}
                    <div class="space-y-2 sm:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Plat Nomor Kendaraan</label>
                        <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-black text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition uppercase"
                            placeholder="Contoh: B 1234 ABC">
                        @error('vehicle_plate') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="space-y-2 sm:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Domisili Lengkap</label>
                        <textarea name="address" rows="3" required 
                            class="w-full bg-slate-50 border border-slate-200 rounded-3xl px-6 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition resize-none leading-relaxed">{{ old('address') }}</textarea>
                        @error('address') <p class="text-red-500 text-[10px] font-black mt-1 uppercase tracking-widest">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-slate-200 hover:bg-black transition-all transform active:scale-95 flex items-center justify-center gap-3">
                        Daftar Sebagai Kurir <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </button>
                    <p class="text-center text-xs font-bold text-slate-400 mt-6">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline ml-1 uppercase tracking-tight">Masuk Sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
