@extends('layouts.app')
@section('title', 'Pembayaran Berhasil - BekasMarket')
@section('content')

<div class="max-w-xl mx-auto text-center py-16">
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-8">
        <i data-lucide="check-circle" class="w-12 h-12 text-green-600"></i>
    </div>
    
    <h1 class="text-3xl font-extrabold text-slate-900 mb-4">Pembayaran Berhasil!</h1>
    <p class="text-slate-500 mb-8">Terima kasih telah berbelanja di BekasMarket. Dana Anda kami simpan dengan aman di sistem Escrow.</p>
    
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 text-left shadow-xs">
        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Detil Pesanan</p>
        <div class="flex justify-between mb-2">
            <span class="text-sm text-slate-500">Nomor Pesanan</span>
            <span class="text-sm font-bold text-slate-900">{{ $order->order_number }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-sm text-slate-500">Status</span>
            <span class="text-sm font-bold text-green-600">Sudah Dibayar</span>
        </div>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('orders.history') }}" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition">
            Lihat Pesanan Saya
        </a>
        <a href="{{ route('home') }}" class="flex-1 bg-white text-slate-600 border border-slate-200 py-3 rounded-xl font-bold hover:bg-slate-50 transition">
            Belanja Lagi
        </a>
    </div>
</div>

@endsection
