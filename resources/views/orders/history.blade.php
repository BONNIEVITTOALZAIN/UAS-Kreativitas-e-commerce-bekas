@extends('layouts.app')
@section('title', 'Riwayat Pesanan - BekasMarket')
@section('content')

<div class="mb-8 px-1">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Pesanan Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Pantau status barang dan pengiriman belanjaanmu.</p>
</div>

@if($orders->isEmpty())
    <div class="bg-white rounded-[2.5rem] border border-slate-200 p-12 text-center shadow-sm">
        <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-200"></i>
        </div>
        <h2 class="text-xl font-bold text-slate-900 mb-2">Belum ada pesanan</h2>
        <p class="text-slate-500 mb-8 max-w-xs mx-auto text-sm">Ayo mulai belanja dan temukan barang impianmu hari ini!</p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-3.5 rounded-2xl font-black text-sm shadow-xl shadow-blue-100 hover:bg-blue-700 transition">
            Lihat Produk Terbaru
        </a>
    </div>
@else
    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white rounded-[2rem] border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition duration-300">
            {{-- Header Card --}}
            <div class="px-6 py-4 bg-slate-50/50 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $order->created_at->format('d M Y') }}</span>
                    <span class="h-1 w-1 bg-slate-200 rounded-full"></span>
                    <span class="text-[10px] font-black text-blue-600 uppercase tracking-widest">{{ $order->order_number }}</span>
                </div>
                
                @php
                    $statusClasses = [
                        'pending'   => 'bg-amber-50 text-amber-600 border-amber-100',
                        'paid'      => 'bg-blue-50 text-blue-600 border-blue-100',
                        'processed' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                        'shipping'  => 'bg-purple-50 text-purple-600 border-purple-100',
                        'delivered' => 'bg-green-50 text-green-600 border-green-100',
                        'completed' => 'bg-slate-900 text-white border-slate-900',
                        'cancelled' => 'bg-red-50 text-red-600 border-red-100',
                    ];
                    $statusLabels = [
                        'pending'   => 'Menunggu Pembayaran',
                        'paid'      => 'Sudah Dibayar',
                        'processed' => 'Sedang Diproses',
                        'shipping'  => 'Sedang Dikirim',
                        'delivered' => 'Sampai Tujuan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter border {{ $statusClasses[$order->status] ?? 'bg-slate-100' }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </div>

            {{-- Product Info --}}
            <div class="p-6">
                <div class="flex flex-col sm:flex-row gap-6">
                    <a href="{{ route('products.show', $order->product) }}" class="w-24 h-24 sm:w-20 sm:h-20 rounded-2xl overflow-hidden bg-slate-100 shrink-0 border border-slate-100">
                        @if($order->product->photos && count($order->product->photos) > 0)
                            <img src="{{ asset('storage/' . $order->product->photos[0]) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                <i data-lucide="image" class="w-6 h-6"></i>
                            </div>
                        @endif
                    </a>
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="font-black text-slate-900 text-lg sm:text-base leading-tight mb-1 truncate">{{ $order->product->name }}</h3>
                        <p class="text-xs font-bold text-slate-400 mb-4 flex items-center gap-1">
                            <i data-lucide="store" class="w-3 h-3"></i> {{ $order->product->user->name }}
                        </p>
                        
                        <div class="flex items-baseline gap-2">
                            <span class="text-xs text-slate-400 font-bold uppercase tracking-widest">Total Belanja:</span>
                            <span class="text-lg font-black text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 shrink-0 justify-center">
                        @if($order->status === 'pending')
                            <a href="{{ route('orders.show', $order) }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-black text-xs text-center shadow-lg shadow-blue-100 hover:bg-blue-700 transition">Bayar Sekarang</a>
                            {{-- Simulasi Tombol untuk Local --}}
                            <form method="POST" action="{{ route('orders.simulate_paid', $order) }}">
                                @csrf
                                <button type="submit" class="w-full bg-green-50 text-green-600 px-6 py-2.5 rounded-xl font-black text-[10px] border border-green-100 hover:bg-green-100 transition mt-1 uppercase tracking-widest">Simulasi Bayar Berhasil</button>
                            </form>
                        @endif

                        @if($order->status === 'delivered')
                            <form method="POST" action="{{ route('orders.complete', $order) }}">
                                @csrf
                                <button type="submit" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-black text-xs hover:bg-black transition flex items-center justify-center gap-2">
                                    <i data-lucide="check-square" class="w-4 h-4"></i> Pesanan Diterima
                                </button>
                            </form>
                        @endif

                        @if($order->status === 'completed')
                             <a href="{{ route('chat.start', $order->product) }}" class="bg-slate-50 text-slate-600 border border-slate-200 px-6 py-2.5 rounded-xl font-black text-xs text-center hover:bg-slate-100 transition">Beli Lagi</a>
                        @endif
                    </div>
                </div>

                @if($order->status === 'cancelled')
                   <div class="mt-6 p-4 bg-red-50 rounded-2xl border border-red-100">
                       <p class="text-[10px] text-red-500 font-black uppercase tracking-widest mb-1 flex items-center gap-1.5">
                           <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> Info Pembatalan
                       </p>
                       <p class="text-xs text-red-400 italic font-medium leading-relaxed">Pesanan dibatalkan secara otomatis karena melewati batas waktu pembayaran (5 menit).</p>
                   </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@endif

@endsection
