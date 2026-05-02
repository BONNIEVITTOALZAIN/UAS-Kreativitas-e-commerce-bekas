@extends('layouts.app')
@section('title', 'Dompet Saya - BekasMarket')
@section('content')

<div class="max-w-4xl mx-auto space-y-8">
    <div class="px-1">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Dompet Saya</h1>
        <p class="text-slate-500 text-sm mt-1 font-medium">Pantau saldo hasil jualanmu dan tarik dana kapan saja.</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-3xl mb-6 text-sm font-bold flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5 shrink-0 text-green-600"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        {{-- Saldo Card --}}
        <div class="md:col-span-5 space-y-6">
            <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-blue-200 relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-32 h-32 bg-white/10 rounded-full"></div>
                
                <p class="text-[10px] sm:text-xs font-black uppercase tracking-[0.2em] opacity-70 mb-4">Saldo Aktif Saat Ini</p>
                <div class="flex items-baseline gap-2 mb-8">
                    <span class="text-xl font-bold opacity-80">Rp</span>
                    <h2 class="text-4xl sm:text-5xl font-black tracking-tighter">{{ number_format($user->balance, 0, ',', '.') }}</h2>
                </div>
                
                <div class="pt-6 border-t border-white/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <p class="text-[10px] leading-relaxed opacity-80 font-medium">Dana aman dalam sistem escrow kami sampai transaksi selesai.</p>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] border border-slate-200 p-6 shadow-xs">
                <h3 class="font-black text-slate-900 mb-5 flex items-center gap-2 text-sm uppercase tracking-wider">
                    <i data-lucide="info" class="w-4 h-4 text-blue-500"></i> Informasi Penarikan
                </h3>
                <div class="space-y-4">
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4 text-green-500"></i>
                        </div>
                        <p class="text-xs text-slate-500 font-medium pt-1">Minimal penarikan adalah **Rp 50.000**.</p>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0">
                            <i data-lucide="clock" class="w-4 h-4 text-blue-500"></i>
                        </div>
                        <p class="text-xs text-slate-500 font-medium pt-1">Waktu proses **1-2 hari kerja** tergantung antrian.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form & History --}}
        <div class="md:col-span-7 space-y-10">
            {{-- Withdraw Form --}}
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h2 class="font-black text-slate-900 flex items-center gap-3">
                        <i data-lucide="send" class="w-5 h-5 text-blue-600"></i> Cairkan Dana
                    </h2>
                </div>
                <div class="p-8">
                    <form action="{{ route('withdraw.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Jumlah Tarik Dana</label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-black text-slate-400">Rp</span>
                                    <input type="number" name="amount" min="50000" max="{{ $user->balance }}" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-lg font-black focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition" placeholder="0">
                                </div>
                                @error('amount') <p class="text-[10px] text-red-500 mt-2 font-bold ml-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Bank</label>
                                    <input type="text" name="bank_name" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition" placeholder="BCA / Mandiri...">
                                </div>
                                <div>
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">No. Rekening</label>
                                    <input type="text" name="account_number" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition" placeholder="000-000-000">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 ml-1">Nama Pemilik Rekening (A.N)</label>
                                    <input type="text" name="account_name" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition" placeholder="Sesuai buku tabungan">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-base shadow-xl shadow-slate-200 hover:bg-black transition transform active:scale-[0.98] disabled:opacity-30 disabled:pointer-events-none" @if($user->balance < 50000) disabled @endif>
                            Ajukan Pencairan Sekarang
                        </button>
                        @if($user->balance < 50000)
                            <p class="text-[10px] text-red-500 text-center font-bold">Saldo minimal Rp 50.000 untuk dapat ditarik.</p>
                        @endif
                    </form>
                </div>
            </div>

            {{-- History --}}
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="font-black text-slate-900">Riwayat</h2>
                    <i data-lucide="clock" class="w-5 h-5 text-slate-300"></i>
                </div>
                
                @if($withdrawals->isEmpty())
                <div class="p-12 text-center text-slate-400">
                    <p class="text-xs font-bold italic">Belum ada riwayat transaksi.</p>
                </div>
                @else
                <div class="overflow-x-auto sm:overflow-visible">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-[10px] text-slate-400 font-black uppercase tracking-widest">
                            <tr>
                                <th class="px-8 py-3">Tanggal</th>
                                <th class="px-8 py-3">Jumlah</th>
                                <th class="px-8 py-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($withdrawals as $w)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-4 text-[10px] font-bold text-slate-500">{{ $w->created_at->format('d M Y') }}</td>
                                <td class="px-8 py-4 font-black text-slate-900">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                                <td class="px-8 py-4 text-right">
                                    <span class="px-2.5 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter border
                                        {{ $w->status === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-100' : 
                                           ($w->status === 'completed' ? 'bg-green-50 text-green-600 border-green-100' : 'bg-red-50 text-red-600 border-red-100') }}">
                                        {{ $w->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
