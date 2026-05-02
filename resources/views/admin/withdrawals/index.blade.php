@extends('layouts.admin')
@section('title', 'Kelola Penarikan Dana - Admin')
@section('page-title', 'Pencairan Dana')
@section('content')

<div class="mb-10 px-1">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Antrian Pencairan</h1>
    <p class="text-slate-500 text-sm mt-1">Review dan verifikasi transfer saldo hasil penjualan seller.</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-3xl mb-8 text-sm font-bold flex items-center gap-3">
    <i data-lucide="check-circle" class="w-5 h-5 shrink-0 text-green-600"></i>
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
    {{-- Desktop View --}}
    <div class="hidden md:block">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Penjual</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Jumlah Cair</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Tujuan Transfer</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Kelola</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($withdrawals as $w)
                <tr class="hover:bg-slate-50/50 transition duration-300">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-3">
                             <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 font-black text-sm">
                                {{ strtoupper(substr($w->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ $w->user->name }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">{{ $w->user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <p class="text-lg font-black text-blue-600 tracking-tighter">Rp {{ number_format($w->amount, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-8 py-5">
                        <div class="space-y-0.5">
                            <p class="text-xs font-black text-slate-700 uppercase">{{ $w->bank_name }}</p>
                            <p class="text-xs font-bold text-slate-500 tracking-widest">{{ $w->account_number }}</p>
                            <p class="text-[10px] text-slate-400 font-medium italic">A.N {{ $w->account_name }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-center">
                         @php
                            $statusStyles = [
                                'pending'   => 'bg-amber-50 text-amber-600 border-amber-100',
                                'completed' => 'bg-green-50 text-green-600 border-green-100',
                                'rejected'  => 'bg-red-50 text-red-600 border-red-100',
                            ];
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $statusStyles[$w->status] ?? 'bg-slate-50' }}">
                            {{ $w->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        @if($w->status === 'pending')
                        <div class="flex items-center justify-end gap-2">
                             <form method="POST" action="{{ route('admin.withdrawals.approve', $w) }}" onsubmit="return confirm('Konfirmasi dana sudah dikirim?')">
                                @csrf
                                <button type="submit" class="p-2.5 bg-green-600 text-white rounded-xl hover:bg-green-700 transition shadow-sm" title="Approve">
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                </button>
                            </form>
                            
                            <div x-data="{ openReject: false }">
                                <button @click="openReject = true" class="p-2.5 bg-red-50 text-red-600 border border-red-100 rounded-xl hover:bg-red-100 transition shadow-sm" title="Reject">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>

                                <template x-teleport="body">
                                    <div x-show="openReject" class="fixed inset-0 z-[160] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                                        <div class="bg-white rounded-[2rem] max-w-md w-full p-8 shadow-2xl">
                                            <h3 class="text-xl font-black text-slate-900 mb-2">Tolak Pencairan</h3>
                                            <p class="text-xs text-slate-500 mb-6">Tuliskan alasan penolakan agar seller mengerti.</p>
                                            <form method="POST" action="{{ route('admin.withdrawals.reject', $w) }}">
                                                @csrf
                                                <textarea name="admin_note" required rows="3" class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-4 text-sm font-bold focus:ring-4 focus:ring-red-500/10 outline-none mb-6" placeholder="Misal: Nomor rekening tidak sesuai..."></textarea>
                                                <div class="flex gap-3">
                                                    <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-2xl font-black text-sm uppercase tracking-widest">Kirim Penolakan</button>
                                                    <button type="button" @click="openReject = false" class="flex-1 bg-slate-100 text-slate-500 py-3 rounded-2xl font-black text-sm uppercase tracking-widest">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        @else
                        <div class="flex items-center justify-end text-slate-200">
                             <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-8 py-20 text-center text-slate-300 italic font-medium">Bagus! Tidak ada antrian pencairan dana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile View --}}
    <div class="md:hidden divide-y divide-slate-100">
        @foreach($withdrawals as $w)
        <div class="p-6 space-y-5">
            <div class="flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400 font-black text-sm">
                        {{ strtoupper(substr($w->user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="font-black text-slate-900 truncate">{{ $w->user->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $w->user->email }}</p>
                    </div>
                </div>
                 <span class="px-2.5 py-1 rounded-lg text-[8px] font-black uppercase border {{ $statusStyles[$w->status] ?? 'bg-slate-50' }}">
                    {{ $w->status }}
                </span>
            </div>

            <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-50">
                 <p class="text-[9px] font-black text-blue-500 uppercase tracking-widest mb-1">Nominal Pencairan</p>
                 <p class="text-xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($w->amount, 0, ',', '.') }}</p>
            </div>

            <div class="space-y-1 px-1">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tujuan: {{ $w->bank_name }}</p>
                <p class="text-sm font-black text-slate-800 tracking-widest">{{ $w->account_number }}</p>
                <p class="text-xs font-bold text-slate-500">A.N {{ $w->account_name }}</p>
            </div>

            @if($w->status === 'pending')
            <div class="flex gap-2 pt-2">
                 <form method="POST" action="{{ route('admin.withdrawals.approve', $w) }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full bg-green-600 text-white py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-green-100">SELESAIKAN</button>
                </form>
                <button @click="$dispatch('open-reject-{{ $w->id }}')" class="flex-1 bg-white border border-slate-200 text-red-500 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest">TOLAK</button>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-100">
        {{ $withdrawals->links() }}
    </div>
</div>

@endsection
