@extends('layouts.app')
@section('title', 'Toko: ' . $user->name . ' - BekasMarket')
@section('content')

{{-- Seller Info Header --}}
<div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden mb-10 relative">
    <div class="h-32 sm:h-48 bg-gradient-to-r from-blue-600 via-indigo-600 to-indigo-700"></div>
    <div class="px-6 sm:px-10 pb-8 relative">
        <div class="flex flex-col sm:flex-row gap-6 -mt-12 sm:-mt-20 items-center sm:items-end">
            {{-- Avatar --}}
            <div class="w-28 h-28 sm:w-40 sm:h-40 rounded-[2.5rem] border-4 border-white bg-white flex items-center justify-center text-blue-700 font-extrabold text-4xl sm:text-6xl shrink-0 shadow-2xl relative">
                {{ strtoupper(substr($user->name, 0, 1)) }}
                <div class="absolute bottom-2 right-2 w-6 h-6 bg-green-500 border-4 border-white rounded-full"></div>
            </div>

            {{-- Info Text --}}
            <div class="flex-1 text-center sm:text-left pt-2">
                <h1 class="text-2xl sm:text-4xl font-black text-slate-900 tracking-tight flex items-center justify-center sm:justify-start gap-3">
                    {{ $user->name }}
                    <i data-lucide="verified" class="w-6 h-6 text-blue-500 fill-blue-500"></i>
                </h1>
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 mt-2 text-slate-500 text-sm font-medium">
                    <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> Sejak {{ $user->created_at->format('M Y') }}</span>
                    <span class="flex items-center gap-1.5"><i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i> Terverifikasi</span>
                </div>
            </div>

            {{-- Action Group --}}
            <div class="shrink-0 flex gap-2">
                 <a href="{{ route('chat.show', $user) }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-3.5 rounded-2xl font-black text-sm shadow-xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-95">
                    <i data-lucide="message-square" class="w-5 h-5"></i> Chat Toko
                </a>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-10 pt-8 border-t border-slate-50">
            <div class="text-center sm:text-left">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Produk Aktif</p>
                <p class="text-2xl font-black text-slate-900">{{ $products->total() }}</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Reputasi</p>
                <div class="flex items-center justify-center sm:justify-start gap-1.5">
                    <i data-lucide="star" class="w-5 h-5 fill-amber-400 text-amber-400"></i>
                    <span class="text-2xl font-black text-slate-900">{{ number_format($averageRating, 1) }}</span>
                </div>
            </div>
             <div class="text-center sm:text-left">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Ulasan</p>
                <p class="text-2xl font-black text-slate-900">{{ $totalReviews }}</p>
            </div>
            <div class="text-center sm:text-left">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</p>
                <span class="inline-flex items-center gap-1 text-[10px] font-black text-green-600 bg-green-50 px-3 py-1 rounded-full uppercase">
                    Aktif Jualan
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Content Tabs --}}
<div x-data="{ tab: 'products' }" class="mb-20">
    <div class="flex gap-8 border-b border-slate-100 mb-8 px-4 overflow-x-auto no-scrollbar">
        <button @click="tab = 'products'" 
                :class="tab === 'products' ? 'border-b-4 border-blue-600 text-slate-900 font-black' : 'text-slate-400 font-bold hover:text-slate-600'"
                class="pb-4 text-sm transition whitespace-nowrap uppercase tracking-widest flex items-center gap-2">
            Produk Terdisplay
        </button>
        <button @click="tab = 'reviews'" 
                :class="tab === 'reviews' ? 'border-b-4 border-blue-600 text-slate-900 font-black' : 'text-slate-400 font-bold hover:text-slate-600'"
                class="pb-4 text-sm transition whitespace-nowrap uppercase tracking-widest flex items-center gap-2">
            Testimoni & Ulasan
        </button>
    </div>

    {{-- Products Grid --}}
    <div x-show="tab === 'products'" x-transition class="px-1">
        @if($products->isEmpty())
        <div class="text-center py-20 bg-white rounded-[2rem] border border-slate-200 shadow-xs">
            <i data-lucide="package-search" class="w-16 h-16 text-slate-200 mx-auto mb-4"></i>
            <p class="font-black text-slate-400 text-xl tracking-tight">Belum ada produk aktif.</p>
        </div>
        @else
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-8">
            @foreach($products as $product)
            <div class="bg-white rounded-[2rem] border border-slate-200 overflow-hidden group hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                <a href="{{ route('products.show', $product) }}" class="aspect-square bg-slate-50 relative overflow-hidden">
                    @if($product->photos && count($product->photos) > 0)
                    <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300"><i data-lucide="image" class="w-10 h-10"></i></div>
                    @endif
                </a>
                <div class="p-6 flex-1 flex flex-col">
                    <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.2em] mb-2">{{ $product->category->name }}</p>
                    <a href="{{ route('products.show', $product) }}" class="font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2 text-base leading-snug mb-4 h-12">{{ $product->name }}</a>
                    <p class="mt-auto font-black text-slate-900 text-xl tracking-tighter">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-12">{{ $products->links() }}</div>
        @endif
    </div>

    {{-- Reviews --}}
    <div x-show="tab === 'reviews'" x-cloak x-transition class="px-1">
        @if($reviews->isEmpty())
        <div class="text-center py-20 bg-white rounded-[2rem] border border-slate-200 shadow-xs">
            <i data-lucide="star-off" class="w-16 h-16 text-slate-200 mx-auto mb-4"></i>
            <p class="font-black text-slate-400 text-xl tracking-tight">Belum ada ulasan pembeli.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($reviews as $review)
            <div class="bg-white rounded-[2rem] border border-slate-200 p-8 shadow-xs">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 font-black">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-black text-slate-900 tracking-tight">{{ $review->user->name }}</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $review->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="flex gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-4 h-4 {{ $i <= $review->rating ? 'fill-amber-400 text-amber-400' : 'text-slate-100' }}"></i>
                        @endfor
                    </div>
                </div>
                <p class="text-slate-600 text-sm font-medium leading-relaxed italic">"{{ $review->comment ?? 'Penjual sangat terpercaya!' }}"</p>
                <div class="mt-6 pt-6 border-t border-slate-50 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 overflow-hidden shrink-0">
                         @if($review->product->photos && count($review->product->photos) > 0)
                            <img src="{{ asset('storage/' . $review->product->photos[0]) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 truncate tracking-tight">Membeli: <span class="text-slate-700">{{ $review->product->name }}</span></p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-12">{{ $reviews->links() }}</div>
        @endif
    </div>
</div>
@endsection
