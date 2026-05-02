@extends('layouts.admin')
@section('title', 'Review Produk - ' . $product->name)
@section('page-title', 'Review Produk')
@section('content')

<div class="mb-5">
    <a href="{{ route('admin.products') }}" class="inline-flex items-center gap-1.5 text-slate-500 hover:text-blue-600 text-sm font-medium transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali ke Daftar Produk
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    {{-- Product Info --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="image" class="w-5 h-5 text-slate-400"></i>
                Foto Produk
            </h2>
            @if($product->photos && count($product->photos) > 0)
            <div class="grid grid-cols-3 gap-3">
                @foreach($product->photos as $photo)
                <img src="{{ asset('storage/' . $photo) }}" class="w-full h-40 object-cover rounded-xl border border-slate-200">
                @endforeach
            </div>
            @else
            <div class="h-40 bg-slate-50 rounded-xl flex flex-col items-center justify-center text-slate-400 gap-2">
                <i data-lucide="image-off" class="w-10 h-10"></i>
                <span class="text-sm">Tidak ada foto</span>
            </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-5 flex items-center gap-2">
                <i data-lucide="info" class="w-5 h-5 text-slate-400"></i>
                Informasi Produk
            </h2>
            <dl class="space-y-4">
                @foreach([
                    ['Nama', $product->name, 'text-slate-900 font-semibold'],
                    ['Kategori', $product->category->name, 'text-slate-700'],
                    ['Kondisi', $product->condition, 'text-slate-700'],
                ] as [$key, $val, $cls])
                <div class="flex gap-4 pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                    <dt class="w-28 text-sm text-slate-500 font-medium shrink-0">{{ $key }}</dt>
                    <dd class="text-sm {{ $cls }}">{{ $val }}</dd>
                </div>
                @endforeach
                <div class="flex gap-4 pb-4 border-b border-slate-100">
                    <dt class="w-28 text-sm text-slate-500 font-medium shrink-0">Harga</dt>
                    <dd class="text-sm font-extrabold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</dd>
                </div>
                <div class="flex gap-4 pb-4 border-b border-slate-100">
                    <dt class="w-28 text-sm text-slate-500 font-medium shrink-0 pt-0.5">Deskripsi</dt>
                    <dd class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</dd>
                </div>
                <div class="flex gap-4">
                    <dt class="w-28 text-sm text-slate-500 font-medium shrink-0">Diajukan</dt>
                    <dd class="text-sm text-slate-700">{{ $product->created_at->format('d M Y, H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Sidebar Actions --}}
    <div class="space-y-5">
        {{-- Status & Approve --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="shield-check" class="w-5 h-5 text-slate-400"></i>
                Status & Aksi
            </h2>
            <div class="mb-5">
                @if($product->status === 'pending')
                    <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 text-sm font-bold px-4 py-2 rounded-full">
                        <i data-lucide="clock" class="w-4 h-4"></i> Menunggu Review
                    </span>
                @elseif($product->status === 'approved')
                    <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm font-bold px-4 py-2 rounded-full">
                        <i data-lucide="circle-check" class="w-4 h-4"></i> Disetujui
                    </span>
                @elseif($product->status === 'rejected')
                    <span class="inline-flex items-center gap-2 bg-red-100 text-red-700 text-sm font-bold px-4 py-2 rounded-full">
                        <i data-lucide="circle-x" class="w-4 h-4"></i> Ditolak
                    </span>
                @endif
            </div>

            @if($product->status === 'rejected' && $product->rejection_reason)
            <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
                <p class="font-semibold mb-1 flex items-center gap-1"><i data-lucide="alert-triangle" class="w-3 h-3"></i> Alasan penolakan:</p>
                <p>{{ $product->rejection_reason }}</p>
            </div>
            @endif

            @if($product->status !== 'approved')
            <form method="POST" action="{{ route('admin.products.approve', $product) }}" class="mb-3">
                @csrf @method('PATCH')
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 transition">
                    <i data-lucide="circle-check" class="w-5 h-5"></i>
                    Setujui Produk
                </button>
            </form>
            @endif

            {{-- FIX #7: Form tolak dengan alasan --}}
            @if($product->status !== 'rejected')
            <form method="POST" action="{{ route('admin.products.reject', $product) }}" id="rejectForm">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                        <i data-lucide="message-square" class="w-3.5 h-3.5 inline-block mr-1"></i>
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="rejection_reason" rows="3" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 transition resize-none"
                        placeholder="Contoh: Foto tidak jelas, harga tidak wajar, deskripsi tidak lengkap...">{{ old('rejection_reason') }}</textarea>
                </div>
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 transition">
                    <i data-lucide="circle-x" class="w-5 h-5"></i>
                    Tolak Produk
                </button>
            </form>
            @endif
        </div>

        {{-- Seller Info --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
            <h2 class="font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-slate-400"></i>
                Informasi Penjual
            </h2>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-extrabold text-lg shrink-0">
                    {{ strtoupper(substr($product->user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-bold text-slate-900">{{ $product->user->name }}</p>
                    <p class="text-slate-500 text-sm">{{ $product->user->email }}</p>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2 text-sm text-slate-500">
                <i data-lucide="package" class="w-4 h-4 text-slate-400"></i>
                Total produk: <strong class="text-slate-700">{{ $product->user->products->count() }}</strong>
            </div>
        </div>
    </div>
</div>
@endsection
