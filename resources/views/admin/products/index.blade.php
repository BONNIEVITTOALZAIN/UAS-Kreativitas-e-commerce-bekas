@extends('layouts.admin')
@section('title', 'Kelola Produk')
@section('page-title', 'Manajemen Produk')
@section('content')

{{-- Filter Bar --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 mb-8">
    <form method="GET" action="{{ route('admin.products') }}" class="flex flex-col lg:flex-row lg:items-end gap-5">
        <div class="flex-1">
            <label class="block text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest ml-1">Cari Produk</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk atau penjual..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-3 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
            </div>
        </div>
        
        <div class="flex flex-wrap gap-2">
            @foreach([''=>'Semua', 'pending'=>'Pending', 'approved'=>'Aktif', 'rejected'=>'Ditolak', 'sold'=>'Terjual'] as $status => $label)
            <a href="{{ route('admin.products', array_filter(['status' => $status, 'search' => request('search')])) }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition border
                    {{ request('status') === $status ? 'bg-blue-600 text-white border-blue-600 shadow-lg shadow-blue-100' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-slate-900 text-white px-8 py-3 rounded-2xl text-sm font-black hover:bg-black transition">
                Cari
            </button>
            @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.products') }}" class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 text-slate-500 rounded-2xl hover:bg-slate-200 transition">
                <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Content --}}
<div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
    {{-- Desktop Table --}}
    <div class="hidden md:block">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Detail Produk</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Penjual</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Harga</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/50 transition group">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl border border-slate-200 overflow-hidden bg-white shrink-0">
                                @if($product->photos && count($product->photos) > 0)
                                <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-slate-200"><i data-lucide="image" class="w-5 h-5"></i></div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="font-black text-slate-900 group-hover:text-blue-600 transition truncate max-w-[200px]">{{ $product->name }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $product->category->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5">
                        <p class="text-sm font-bold text-slate-700">{{ $product->user->name }}</p>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <p class="font-black text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </td>
                    <td class="px-8 py-5 text-center">
                        @php
                            $statusStyles = [
                                'pending'  => 'bg-amber-50 text-amber-600 border-amber-100',
                                'approved' => 'bg-green-50 text-green-600 border-green-100',
                                'rejected' => 'bg-red-50 text-red-600 border-red-100',
                                'sold'     => 'bg-purple-50 text-purple-600 border-purple-100',
                            ];
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $statusStyles[$product->status] ?? 'bg-slate-50' }}">
                            {{ $product->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <a href="{{ route('admin.products.show', $product) }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-2 rounded-xl text-[10px] font-black text-slate-600 hover:bg-slate-50 transition shadow-sm">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> DETAIL
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-8 py-20 text-center text-slate-300 italic font-medium">Belum ada produk terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden divide-y divide-slate-100">
        @foreach($products as $product)
        <div class="p-6">
            <div class="flex gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl border border-slate-200 overflow-hidden shrink-0">
                     @if($product->photos && count($product->photos) > 0)
                        <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-full h-full object-cover">
                    @endif
                </div>
                <div class="min-w-0">
                    <h3 class="font-black text-slate-900 truncate tracking-tight">{{ $product->name }}</h3>
                    <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <div class="mt-2 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[8px] font-black uppercase border border-slate-100 bg-slate-50">
                            {{ $product->category->name }}
                        </span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[8px] font-black uppercase border border-blue-50 bg-blue-50 text-blue-600">
                            {{ $product->status }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Oleh: {{ $product->user->name }}</p>
                <a href="{{ route('admin.products.show', $product) }}" class="bg-slate-900 text-white px-5 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest">Detail</a>
            </div>
        </div>
        @endforeach
    </div>

    <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-100">
        {{ $products->links() }}
    </div>
</div>

@endsection
