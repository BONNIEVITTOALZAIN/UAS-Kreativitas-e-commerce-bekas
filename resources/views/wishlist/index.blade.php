@extends('layouts.app')
@section('title', 'Wishlist Saya - BekasMarket')
@section('content')

<div class="mb-10 px-2 flex items-center justify-between">
    <div class="min-w-0">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Wishlist Saya</h1>
        <p class="text-slate-500 text-sm mt-1">Simpan barang impian dan check out saat Anda siap.</p>
    </div>
    <div class="hidden sm:block w-16 h-16 bg-pink-50 rounded-3xl flex items-center justify-center">
        <i data-lucide="heart" class="w-8 h-8 text-pink-500 fill-pink-500"></i>
    </div>
</div>

@if(session('success'))
<div class="bg-green-50 border border-green-100 text-green-600 p-5 rounded-3xl mb-8 text-xs font-black uppercase tracking-widest flex items-center gap-3">
    <i data-lucide="check-circle" class="w-5 h-5"></i>
    {{ session('success') }}
</div>
@endif

@if($wishlists->isEmpty())
<div class="bg-white rounded-[3rem] border border-slate-200 shadow-xl py-24 text-center flex flex-col items-center px-6 transition-all">
    <div class="w-24 h-24 bg-slate-50 rounded-[2rem] flex items-center justify-center mb-6 animate-bounce">
        <i data-lucide="heart-off" class="w-10 h-10 text-slate-200"></i>
    </div>
    <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-2">Belum ada barang tersimpan</h2>
    <p class="text-slate-400 text-sm max-w-sm mx-auto leading-relaxed mb-10">Jelajahi pasar kami dan simpan produk yang menurut Anda menarik untuk dilihat nanti.</p>
    <a href="{{ route('home') }}" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-black text-sm shadow-2xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-95">
        Mulai Menjelajah
    </a>
</div>
@else
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-8 mb-20">
    @foreach($wishlists as $wishlist)
    @php $product = $wishlist->product; @endphp
    @if($product)
    <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 relative flex flex-col h-full">
        {{-- Remove Heart Overlay --}}
        <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute top-4 right-4 z-20">
            @csrf
            <button type="submit" class="w-10 h-10 bg-white shadow-xl rounded-2xl flex items-center justify-center text-pink-500 hover:scale-110 active:scale-90 transition-all duration-300">
                <i data-lucide="heart" class="w-5 h-5 fill-pink-500"></i>
            </button>
        </form>
        
        <a href="{{ route('products.show', $product) }}" class="block aspect-square overflow-hidden bg-slate-50 shrink-0">
            @if($product->photos && count($product->photos) > 0)
            <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            @else
            <div class="w-full h-full flex items-center justify-center text-slate-200"><i data-lucide="image" class="w-10 h-10"></i></div>
            @endif
            
            @if($product->status === 'sold')
            <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-[2px] flex items-center justify-center">
                <span class="bg-white text-slate-900 px-5 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-xl">Sudah Terjual</span>
            </div>
            @endif
        </a>

        <div class="p-6 flex-1 flex flex-col">
            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-2">{{ $product->category->name }}</p>
            <a href="{{ route('products.show', $product) }}" class="font-bold text-slate-900 text-base mb-3 line-clamp-2 hover:text-blue-600 transition leading-snug">{{ $product->name }}</a>
            <div class="mt-auto">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Harga Saat Ini</p>
                <div class="flex items-center justify-between">
                    <span class="font-black text-blue-600 text-xl tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-slate-200 opacity-0 group-hover:opacity-100 transition-all group-hover:translate-x-1"></i>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endforeach
</div>
<div class="py-10">
    {{ $wishlists->links() }}
</div>
@endif
@endsection
