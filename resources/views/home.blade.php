@extends('layouts.app')
@section('title', 'Marketplace - BekasMarket')
@section('content')

{{-- Hero --}}
<div class="relative overflow-hidden bg-white rounded-3xl border border-slate-200 shadow-sm mb-12">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-indigo-100 opacity-60"></div>
    <div class="relative px-8 py-16 sm:py-20 flex flex-col items-center text-center">
        <span class="inline-flex items-center gap-1.5 bg-blue-100 text-blue-700 text-xs font-bold px-4 py-1.5 rounded-full mb-4 uppercase tracking-widest">
            <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i> Marketplace Barang Bekas
        </span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 mb-4 leading-tight">
            Beli & Jual Barang Bekas <br>
            <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Berkualitas</span>
        </h1>
        <p class="max-w-xl text-slate-600 text-lg mb-8">
            Temukan ribuan barang bekas terpercaya dengan harga terbaik. Hemat lebih banyak, dapatkan lebih banyak.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#products" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-3.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-0.5 transition duration-200">
                <i data-lucide="search" class="w-5 h-5"></i>
                Lihat Produk
            </a>
            @guest
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white text-slate-700 px-8 py-3.5 rounded-xl font-bold border border-slate-200 hover:bg-slate-50 hover:-translate-y-0.5 transition duration-200">
                <i data-lucide="store" class="w-5 h-5"></i>
                Jadi Penjual
            </a>
            @endguest
        </div>
    </div>
</div>

{{-- Filter & Search --}}
<div id="products" class="bg-white rounded-2xl border border-slate-200 p-5 mb-8 shadow-xs">
    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Cari Produk</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama produk..."
                    class="w-full border border-slate-300 rounded-xl pl-10 pr-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
            </div>
        </div>
        <div class="min-w-36">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Kategori</label>
            <select name="category" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm bg-white">
                <option value="">Semua</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="min-w-32">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Min Harga</label>
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Rp 0" min="0"
                class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>
        <div class="min-w-32">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Max Harga</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Rp Max" min="0"
                class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>

        <div class="min-w-36">
            <label class="block text-xs font-semibold text-slate-500 mb-1 uppercase tracking-wider">Urutkan</label>
            <select name="sort" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm bg-white">
                <option value="">Terbaru</option>
                <option value="termurah"  {{ request('sort') == 'termurah'  ? 'selected' : '' }}>Harga Terendah</option>
                <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
        </div>
        <button type="submit"
            class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2.5 rounded-xl font-semibold hover:bg-blue-700 transition text-sm">
            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Filter
        </button>
        @if(request()->hasAny(['q','category','min_price','max_price','sort']))
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-slate-100 text-slate-600 px-5 py-2.5 rounded-xl font-semibold hover:bg-slate-200 transition text-sm">
            <i data-lucide="x" class="w-4 h-4"></i> Reset
        </a>
        @endif
    </form>
</div>

{{-- Products Grid --}}
@if($products->isEmpty())
<div class="text-center py-24 text-slate-400 flex flex-col items-center gap-3">
    <i data-lucide="package-x" class="w-16 h-16 text-slate-300"></i>
    <p class="text-xl font-semibold text-slate-500">Tidak ada produk ditemukan.</p>
    <p class="text-sm">Coba kata kunci atau filter yang berbeda.</p>
</div>
@else
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @foreach($products as $product)
    <div class="group bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col relative">
        @auth
            @if(auth()->id() !== $product->user_id)
            <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="absolute top-3 right-3 z-10">
                @csrf
                @php $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center transition shadow-sm bg-white/90 backdrop-blur {{ $inWishlist ? 'text-pink-500 hover:bg-red-50' : 'text-slate-400 hover:text-pink-500' }}">
                    <i data-lucide="heart" class="w-4 h-4 {{ $inWishlist ? 'fill-pink-500' : '' }}"></i>
                </button>
            </form>
            @endif
        @endauth

        <a href="{{ route('products.show', $product) }}" class="block relative aspect-square overflow-hidden bg-slate-100">
            @if($product->photos && count($product->photos) > 0)
                <img src="{{ asset('storage/' . $product->photos[0]) }}" alt="{{ $product->name }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-300">
                    <i data-lucide="image" class="w-10 h-10"></i>
                </div>
            @endif
        </a>
        <div class="p-4 sm:p-5 flex flex-col flex-1">
            <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">
                {{ $product->category->name }}
            </span>
            <a href="{{ route('products.show', $product) }}" class="text-sm sm:text-lg font-bold text-slate-900 line-clamp-2 group-hover:text-blue-600 transition">{{ $product->name }}</a>
            <p class="text-base sm:text-xl font-extrabold text-blue-600 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <div class="mt-auto pt-4 flex items-center text-slate-500 text-xs sm:text-sm">
                <a href="{{ route('seller.show', $product->user) }}" class="flex items-center gap-1.5 hover:text-blue-600 transition font-medium">
                    <div class="w-5 h-5 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 text-[10px] shrink-0 font-bold">
                        {{ strtoupper(substr($product->user->name, 0, 1)) }}
                    </div>
                    <span class="truncate">{{ $product->user->name }}</span>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-10">{{ $products->links() }}</div>
@endif
@endsection
