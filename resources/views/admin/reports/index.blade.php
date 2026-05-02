@extends('layouts.admin')
@section('title', 'Laporan Produk')
@section('page-title', 'Laporan')
@section('content')

<div class="mb-10 px-1">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Laporan Pengguna</h1>
    <p class="text-slate-500 text-sm mt-1">Review laporan penipuan atau barang yang melanggar aturan.</p>
</div>

{{-- Success Alert --}}
@if(session('success'))
<div class="bg-green-50 border border-green-100 text-green-600 p-5 rounded-[2rem] mb-8 text-xs font-black uppercase tracking-widest flex items-center gap-3">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
    {{-- Desktop Table --}}
    <div class="hidden md:block">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Informasi Laporan</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Objek Laporan</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reports as $report)
                <tr class="hover:bg-slate-50/50 transition duration-300 group">
                    <td class="px-8 py-5">
                        <div class="min-w-0">
                            <p class="font-black text-red-600 tracking-tighter text-lg leading-tight">{{ $report->reason }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Oleh: {{ $report->user->name }}</p>
                                <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                                <p class="text-[10px] font-bold text-slate-400">{{ $report->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <div class="space-y-1">
                            <a href="{{ route('admin.products.show', $report->product) }}" class="inline-flex items-center gap-2 font-black text-slate-900 group-hover:text-blue-600 transition truncate max-w-[200px]">
                                {{ $report->product->name }}
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Seller: {{ $report->product->user->name }}</p>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        @php
                            $statusStyles = [
                                'pending'  => 'bg-amber-50 text-amber-600 border-amber-100',
                                'resolved' => 'bg-green-50 text-green-600 border-green-100',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $statusStyles[$report->status] ?? 'bg-slate-50' }}">
                            {{ $report->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        @if($report->status === 'pending')
                         <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" onsubmit="return confirm('Selesaikan laporan ini?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition shadow-lg shadow-slate-200">
                                Selesaikan
                            </button>
                        </form>
                        @else
                        <div class="flex items-center justify-end text-slate-200">
                             <i data-lucide="check-circle" class="w-6 h-6"></i>
                        </div>
                        @endif
                    </td>
                </tr>
                <tr class="bg-slate-50/30">
                    <td colspan="4" class="px-8 py-3">
                         <p class="text-xs italic text-slate-500 font-medium">"{{ $report->description }}"</p>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-8 py-20 text-center text-slate-300 italic font-medium">Bagus! Tidak ada laporan pelanggaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile View --}}
    <div class="md:hidden divide-y divide-slate-100">
        @foreach($reports as $report)
        <div class="p-6 space-y-4">
             <div class="flex justify-between items-start">
                  <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border border-red-100">
                    {{ $report->reason }}
                </span>
                <span class="text-[9px] font-black text-slate-300 uppercase underline">{{ $report->created_at->format('d M Y') }}</span>
             </div>
             
             <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                  <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Produk Dilaporkan</p>
                  <a href="{{ route('admin.products.show', $report->product) }}" class="font-black text-slate-900 block mb-1 underline">{{ $report->product->name }}</a>
                  <p class="text-[9px] font-bold text-slate-400">Seller: {{ $report->product->user->name }}</p>
             </div>

             <div class="px-1 text-sm text-slate-600 italic">
                 "{{ $report->description }}"
             </div>

             @if($report->status === 'pending')
             <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                @csrf @method('PATCH')
                <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest">Tandai Selesai</button>
            </form>
             @endif
        </div>
        @endforeach
    </div>

    <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-100">
        {{ $reports->links() }}
    </div>
</div>

@endsection
