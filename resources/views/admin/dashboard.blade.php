@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-5 mb-8">
    @php
    $cards = [
        ['label' => 'Total Pengguna',  'value' => $stats['total_users'],     'icon' => 'users',         'color' => 'blue'],
        ['label' => 'Total Penjual',   'value' => $stats['total_penjual'],   'icon' => 'store',         'color' => 'indigo'],
        ['label' => 'Total Produk',    'value' => $stats['total_produk'],    'icon' => 'package',       'color' => 'slate'],
        ['label' => 'Menunggu Review', 'value' => $stats['produk_pending'],  'icon' => 'clock',         'color' => 'amber'],
        ['label' => 'Produk Aktif',    'value' => $stats['produk_approved'], 'icon' => 'circle-check',  'color' => 'green'],
        ['label' => 'Laporan Baru',    'value' => $stats['total_laporan'],   'icon' => 'flag',          'color' => 'red'],
    ];
    $colorMap = [
        'blue'   => ['bg' => 'bg-blue-50',   'icon' => 'text-blue-500'],
        'indigo' => ['bg' => 'bg-indigo-50', 'icon' => 'text-indigo-500'],
        'slate'  => ['bg' => 'bg-slate-50',  'icon' => 'text-slate-500'],
        'amber'  => ['bg' => 'bg-amber-50',  'icon' => 'text-amber-500'],
        'green'  => ['bg' => 'bg-green-50',  'icon' => 'text-green-500'],
        'red'    => ['bg' => 'bg-red-50',    'icon' => 'text-red-500'],
    ];
    @endphp
    @foreach($cards as $card)
    @php $c = $colorMap[$card['color']]; @endphp
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:shadow-md transition">
        <div class="{{ $c['bg'] }} w-10 h-10 rounded-xl flex items-center justify-center mb-4">
            <i data-lucide="{{ $card['icon'] }}" class="w-5 h-5 {{ $c['icon'] }}"></i>
        </div>
        <div class="text-3xl font-extrabold text-slate-900 leading-none">{{ $card['value'] }}</div>
        <div class="text-xs text-slate-500 mt-1.5 font-medium">{{ $card['label'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    {{-- Chart --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 overflow-hidden">
        <h2 class="font-bold text-slate-900 mb-6 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-500"></i> Statistik Produk Baru (7 Hari Terakhir)
        </h2>
        <div class="relative w-full h-72">
            <canvas id="productChart"></canvas>
        </div>
    </div>

    {{-- Pending Products --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="clock" class="w-5 h-5 text-amber-500"></i>
                <h2 class="font-bold text-slate-900">Menunggu Review</h2>
            </div>
            <a href="{{ route('admin.products', ['status' => 'pending']) }}" class="text-sm text-blue-600 hover:underline font-medium flex items-center gap-1">
                Lihat <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        @if($pending->isEmpty())
        <div class="text-center py-12 text-slate-400 text-sm flex flex-col items-center justify-center flex-1">
            <i data-lucide="check-circle-2" class="w-10 h-10 text-green-300 mb-2"></i>
            <p>Tidak ada produk menunggu review.</p>
        </div>
        @else
        <ul class="divide-y divide-slate-100 overflow-y-auto max-h-72">
            @foreach($pending as $product)
            <li class="p-4 hover:bg-slate-50 transition flex items-center gap-3">
                @if($product->photos && count($product->photos) > 0)
                <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-12 h-12 rounded-lg object-cover bg-slate-100">
                @else
                <div class="w-12 h-12 rounded-lg bg-slate-100 flex items-center justify-center text-slate-300">
                    <i data-lucide="image" class="w-5 h-5"></i>
                </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-slate-900 line-clamp-1 text-sm">{{ $product->name }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $product->user->name }} &bull; {{ $product->category->name }}</p>
                </div>
                <a href="{{ route('admin.products.show', $product) }}" class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-100 transition shrink-0">
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('productChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dates) !!},
            datasets: [{
                label: 'Produk Baru',
                data: {!! json_encode($counts) !!},
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9', drawBorder: false }, ticks: { precision: 0, color: '#64748b' } },
                x: { grid: { display: false, drawBorder: false }, ticks: { color: '#64748b' } }
            }
        }
    });
</script>
@endsection
