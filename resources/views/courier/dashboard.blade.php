@extends('layouts.app')
@section('title', 'Dashboard Kurir - BekasMarket')
@section('content')

<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Dashboard Kurir</h1>
    <p class="text-slate-500 text-sm sm:text-base mt-1">Kelola pengambilan dan pengantaran paket BekasMarket.</p>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-3">
    <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 text-green-500"></i>
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12">
    {{-- Siap Diambil Section --}}
    <div>
        <div class="flex items-center justify-between mb-6 px-1">
            <h2 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i data-lucide="package-plus" class="w-5 h-5 text-blue-600"></i>
                Tersedia untuk Diambil
            </h2>
            <span class="bg-blue-100 text-blue-700 text-[10px] font-black px-2.5 py-1 rounded-full">{{ $availableOrders->count() }} PAKET</span>
        </div>
        
        <div class="space-y-6">
            @forelse($availableOrders as $order)
            <div class="bg-white rounded-[2rem] border border-slate-200 p-6 shadow-xs hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="min-w-0">
                        <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest leading-none mb-2">{{ $order->order_number }}</p>
                        <h3 class="font-bold text-slate-900 truncate pr-4">{{ $order->product->name }}</h3>
                    </div>
                </div>
                
                <div class="bg-slate-50 rounded-2xl p-4 mb-6 space-y-3">
                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-4 h-4 text-red-500 mt-1 shrink-0"></i>
                        <div class="min-w-0">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Lokasi Pengiriman</p>
                            <p class="text-xs text-slate-700 font-bold leading-relaxed line-clamp-2 italic">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('kurir.pickup', $order) }}">
                    @csrf
                    <button type="submit" class="w-full bg-slate-900 text-white py-3.5 rounded-2xl font-black text-sm shadow-lg shadow-slate-100 hover:bg-black transition-all transform active:scale-95 flex items-center justify-center gap-2">
                        <i data-lucide="truck" class="w-4 h-4"></i> Ambil Paket Ini
                    </button>
                </form>
            </div>
            @empty
            <div class="bg-slate-50 border-2 border-dashed border-slate-100 rounded-[2rem] p-12 text-center text-slate-400">
                <i data-lucide="package" class="w-10 h-10 mx-auto mb-3 opacity-20"></i>
                <p class="text-sm font-bold">Tidak ada paket tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Pengantaran Aktif Section --}}
    <div>
        <div class="flex items-center justify-between mb-6 px-1">
            <h2 class="text-lg font-black text-slate-900 flex items-center gap-2">
                <i data-lucide="navigation" class="w-5 h-5 text-indigo-600"></i>
                Pengantaran Aktif
            </h2>
            <span class="bg-indigo-100 text-indigo-700 text-[10px] font-black px-2.5 py-1 rounded-full">{{ $myOrders->count() }} PAKET</span>
        </div>
        
        <div class="space-y-6">
            @forelse($myOrders as $order)
            <div class="bg-white rounded-[2rem] border-2 border-indigo-50 p-6 shadow-xl relative overflow-hidden group">
                <div class="absolute -right-12 -top-12 w-32 h-32 bg-indigo-50/30 rounded-full group-hover:scale-125 transition-transform duration-700"></div>
                
                <div class="relative flex justify-between items-center mb-6">
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-indigo-100">
                        {{ $order->status === 'shipping' ? 'SEDANG DIKIRIM' : 'SAMPAI' }}
                    </span>
                    <p class="text-[10px] font-black text-slate-300 uppercase letter-spacing-1">{{ $order->tracking_number }}</p>
                </div>
                
                <h3 class="relative font-black text-slate-900 text-lg mb-6">{{ $order->product->name }}</h3>
                
                <div class="relative grid grid-cols-2 gap-3 mb-6">
                    <div class="bg-slate-50 p-3 rounded-2xl flex items-center gap-3">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 shrink-0"></i>
                        <div class="min-w-0">
                            <p class="text-[8px] text-slate-400 font-black uppercase leading-none mb-1">Penerima</p>
                            <p class="text-[10px] font-bold text-slate-800 truncate">{{ $order->recipient_name }}</p>
                        </div>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-2xl flex items-center gap-3">
                        <i data-lucide="phone" class="w-4 h-4 text-slate-400 shrink-0"></i>
                        <div class="min-w-0">
                            <p class="text-[8px] text-slate-400 font-black uppercase leading-none mb-1">Kontak</p>
                            <p class="text-[10px] font-bold text-slate-800 truncate">{{ $order->recipient_phone }}</p>
                        </div>
                    </div>
                </div>

                @if($order->status === 'shipping')
                <div class="relative pt-6 border-t border-slate-100">
                    <form method="POST" action="{{ route('kurir.deliver', $order) }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf
                        <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                            <label class="block text-[10px] font-black text-blue-500 uppercase tracking-widest mb-3">Unggah Bukti Sampai (POD)</label>
                            <input type="file" name="pod_photo" required accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition cursor-pointer">
                            @error('pod_photo') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-black text-sm shadow-xl shadow-blue-100 hover:bg-blue-700 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                             Update Pesanan Sampai <i data-lucide="check-circle" class="w-5 h-5 text-white"></i>
                        </button>
                    </form>
                </div>
                @else
                <div class="relative flex flex-col gap-3">
                    <div class="flex items-center justify-center gap-2 text-green-600 font-black text-[10px] bg-green-50 py-3 rounded-2xl border border-green-100 uppercase tracking-widest">
                        <i data-lucide="check" class="w-4 h-4"></i> Paket Berhasil Terantar
                    </div>
                    @if($order->pod_photo)
                    <div class="relative rounded-2xl overflow-hidden border-2 border-slate-100 aspect-video group-hover:border-indigo-100 transition-colors">
                        <img src="{{ asset('storage/' . $order->pod_photo) }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            @empty
            <div class="bg-slate-50 border-2 border-dashed border-slate-100 rounded-[2rem] p-12 text-center text-slate-400">
                <i data-lucide="navigation-off" class="w-10 h-10 mx-auto mb-3 opacity-20"></i>
                <p class="text-sm font-bold">Anda tidak memiliki pengantaran aktif.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection
