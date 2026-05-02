@extends('layouts.app')
@section('title', 'Dashboard Penjual - BekasMarket')
@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
            <i data-lucide="store" class="w-6 h-6 text-blue-600"></i>
            Dashboard Penjual
        </h1>
        <p class="text-slate-500 text-sm mt-1">Selamat datang, <span class="font-semibold text-blue-600">{{ auth()->user()->name }}</span>!</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('wallet.index') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-700 px-5 py-2.5 rounded-xl font-semibold hover:bg-slate-50 transition text-sm">
            <i data-lucide="wallet" class="w-4 h-4 text-blue-600"></i>
            Saldo: Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}
        </a>
        <a href="{{ route('penjual.products.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition text-sm">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Ajukan Produk
        </a>
    </div>
</div>

{{-- Pesanan Masuk (Escrow) --}}
@php
    $incomingOrders = auth()->user()->products()->with(['orders' => function($q) {
        $q->whereIn('status', ['paid', 'processed', 'shipping', 'delivered'])->with('buyer');
    }])->get()->pluck('orders')->flatten();
@endphp

@if($incomingOrders->isNotEmpty())
<div class="mb-10">
    <h2 class="font-extrabold text-slate-900 mb-4 px-1 flex items-center gap-2">
        <i data-lucide="shopping-cart" class="w-5 h-5 text-blue-600"></i>
        Pesanan Masuk
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($incomingOrders as $order)
        <div class="bg-white rounded-3xl border-2 border-blue-50 p-6 shadow-xs hover:shadow-md transition duration-300">
            <div class="flex justify-between items-start mb-4">
                <div class="min-w-0">
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">{{ $order->order_number }}</span>
                    <h3 class="font-bold text-slate-900 truncate pr-4">{{ $order->product->name }}</h3>
                </div>
                <div class="shrink-0 px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-tighter border border-green-100">
                    {{ $order->status === 'paid' ? 'Perlu Diproses' : $order->status }}
                </div>
            </div>
            
            <div class="flex items-center gap-3 mb-6 p-4 bg-slate-50 rounded-2xl">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-black text-xs">
                    {{ substr($order->buyer->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-black text-slate-800 truncate">{{ $order->buyer->name }}</p>
                    <p class="text-[10px] text-slate-500">{{ $order->recipient_phone }}</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-indigo-50/30 p-3 rounded-xl">
                    <p class="text-[10px] text-indigo-400 uppercase font-black mb-1">Alamat Pengiriman:</p>
                    <p class="text-xs text-slate-600 italic line-clamp-2">{{ $order->shipping_address }}</p>
                </div>

                @if($order->status === 'paid')
                <form method="POST" action="{{ route('orders.process', $order) }}">
                    @csrf
                    <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-2xl font-black text-sm hover:bg-black transition-all transform active:scale-95 flex items-center justify-center gap-2">
                        <i data-lucide="package-check" class="w-4 h-4"></i> Tandai Siap Kirim
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Stats Grid --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-10">
    @php
    $statCards = [
        ['label' => 'Total',      'value' => $stats['total'],    'icon' => 'package',       'bg' => 'bg-slate-50',   'color' => 'text-slate-500'],
        ['label' => 'Review',     'value' => $stats['pending'],  'icon' => 'clock',          'bg' => 'bg-amber-50',   'color' => 'text-amber-500'],
        ['label' => 'Disetujui',  'value' => $stats['approved'], 'icon' => 'check-circle',   'bg' => 'bg-green-50',   'color' => 'text-green-500'],
        ['label' => 'Ditolak',    'value' => $stats['rejected'], 'icon' => 'alert-circle',       'bg' => 'bg-red-50',     'color' => 'text-red-500'],
        ['label' => 'Terjual',    'value' => $stats['sold'],     'icon' => 'verified',     'bg' => 'bg-blue-50',  'color' => 'text-blue-500'],
    ];
    @endphp
    @foreach($statCards as $card)
    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-xs flex flex-col items-start transition hover:border-blue-200 group">
        <div class="{{ $card['bg'] }} w-10 h-10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
            <i data-lucide="{{ $card['icon'] }}" class="w-5 h-5 {{ $card['color'] }}"></i>
        </div>
        <div class="text-3xl font-black text-slate-900 tracking-tight">{{ $card['value'] }}</div>
        <div class="text-[10px] text-slate-400 mt-2 font-black uppercase tracking-widest">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- Products Section --}}
<div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div class="flex items-center gap-3">
            <i data-lucide="layers" class="w-5 h-5 text-slate-400"></i>
            <h2 class="font-black text-slate-900 tracking-tight">Daftar Produk Saya</h2>
        </div>
    </div>

    @if($products->isEmpty())
    <div class="text-center py-20 text-slate-400 flex flex-col items-center gap-4">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center">
            <i data-lucide="inbox" class="w-8 h-8 text-slate-200"></i>
        </div>
        <p class="font-bold text-slate-500">Anda belum memiliki produk yang dipajang.</p>
    </div>
    @else
    {{-- Desktop Table --}}
    <div class="hidden sm:block overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4 text-left">Detail Produk</th>
                    <th class="px-8 py-4 text-left">Harga Jual</th>
                    <th class="px-8 py-4 text-left">Status Verifikasi</th>
                    <th class="px-8 py-4 text-right">Kelola</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $product)
                <tr class="hover:bg-slate-50/50 transition duration-300">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            @if($product->photos && count($product->photos) > 0)
                                <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 shadow-sm">
                            @endif
                            <div class="font-bold text-slate-900">{{ $product->name }}</div>
                        </div>
                    </td>
                    <td class="px-8 py-5 font-black text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter
                            {{ $product->status === 'approved' ? 'bg-green-50 text-green-600 border border-green-100' : 'bg-slate-100 text-slate-500' }}">
                            {{ $product->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <a href="{{ route('penjual.products.edit', $product) }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 shadow-xs transition">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Version (Cards) --}}
    <div class="sm:hidden divide-y divide-slate-100">
        @foreach($products as $product)
        <div class="p-4 space-y-4">
            <div class="flex gap-4">
                @if($product->photos && count($product->photos) > 0)
                    <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-16 h-16 rounded-2xl object-cover shadow-xs shrink-0">
                @endif
                <div class="min-w-0 flex-1">
                    <h4 class="font-bold text-slate-900 truncate">{{ $product->name }}</h4>
                    <p class="text-[10px] font-black text-blue-600 mt-1 uppercase tracking-widest">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="flex items-center justify-between pt-2">
                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border border-slate-100 {{ $product->status === 'approved' ? 'bg-green-50 text-green-600' : 'bg-slate-50 text-slate-500' }}">
                    {{ $product->status }}
                </span>
                <a href="{{ route('penjual.products.edit', $product) }}" class="bg-slate-50 text-slate-600 px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest border border-slate-100">Edit</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@endsection
