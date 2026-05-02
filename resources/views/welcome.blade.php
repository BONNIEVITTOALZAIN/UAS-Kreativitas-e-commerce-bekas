@extends('layouts.app')

@section('title', 'Marketplace Barang Bekas')

@section('content')
<div class="relative overflow-hidden bg-white rounded-3xl border border-slate-200 shadow-sm mb-12">
    <div class="absolute inset-0 bg-linear-to-br from-blue-50 to-indigo-50 opacity-50"></div>
    <div class="relative px-8 py-16 sm:px-16 sm:py-24 lg:py-32 flex flex-col items-center text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl mb-6">
            Beli & Jual Barang <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Bekas Berkualitas</span>
        </h1>
        <p class="max-w-2xl text-lg text-slate-600 mb-10">
            Temukan barang impianmu dengan harga terjangkau atau jual barang yang sudah tidak terpakai agar lebih bermanfaat bagi orang lain.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="#products" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 hover:-translate-y-1 transition duration-300">
                Mulai Belanja
            </a>
            <a href="/register" class="bg-white text-slate-700 px-8 py-4 rounded-xl font-bold border border-slate-200 hover:bg-slate-50 hover:-translate-y-1 transition duration-300">
                Jadi Penjual
            </a>
        </div>
    </div>
</div>

<div id="products" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <!-- Sample Product Card -->
    @foreach(range(1, 8) as $item)
    <div class="group bg-white rounded-2xl border border-slate-200 shadow-xs hover:shadow-xl transition-all duration-300 overflow-hidden">
        <div class="relative h-64 overflow-hidden bg-slate-100">
            <img src="https://via.placeholder.com/400x400" alt="Product" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold text-blue-600 shadow-sm">
                Elektronik
            </div>
        </div>
        <div class="p-6">
            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Bekas • Bagus</span>
            <h3 class="text-lg font-bold text-slate-900 mt-1 line-clamp-1 group-hover:text-blue-600 transition">Nama Produk Contoh #{{ $item }}</h3>
            <p class="text-xl font-extrabold text-blue-600 mt-2">Rp 1.500.000</p>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                <div class="flex items-center space-x-2 text-slate-500 text-sm">
                     <span class="font-medium">Penjual A</span>
                </div>
                <button class="bg-slate-50 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
