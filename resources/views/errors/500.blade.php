@extends('layouts.app')
@section('title', 'Terjadi Kesalahan - BekasMarket')
@section('content')
<div class="min-h-[60vh] flex flex-col items-center justify-center text-center">
    <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mb-6">
        <i data-lucide="server-crash" class="w-12 h-12 text-red-500"></i>
    </div>
    <h1 class="text-4xl font-extrabold text-slate-900 mb-2">500</h1>
    <h2 class="text-xl font-bold text-slate-800 mb-4">Terjadi Kesalahan Server</h2>
    <p class="text-slate-500 max-w-md mx-auto mb-8">Maaf, sistem sedang mengalami gangguan sementara. Silakan coba beberapa saat lagi.</p>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-blue-700 transition">
        <i data-lucide="refresh-cw" class="w-5 h-5"></i> Muat Ulang
    </a>
</div>
@endsection
