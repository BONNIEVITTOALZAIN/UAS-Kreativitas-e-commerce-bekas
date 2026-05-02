<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - BekasMarket</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [data-lucide] { display: inline-block; }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside class="w-64 bg-slate-950 text-slate-100 flex flex-col shrink-0 shadow-2xl">
        <div class="px-5 py-5 border-b border-slate-800">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <a href="{{ route('home') }}" class="text-lg font-extrabold text-white leading-none">BekasMarket</a>
                    <p class="text-xs text-slate-500 font-medium">Admin Panel</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
            @php
            $navItems = [
                ['route' => 'admin.dashboard', 'label' => 'Dashboard',  'icon' => 'layout-dashboard'],
                ['route' => 'admin.users',      'label' => 'Pengguna',   'icon' => 'users'],
                ['route' => 'admin.products',   'label' => 'Produk',     'icon' => 'package'],
                ['route' => 'admin.categories', 'label' => 'Kategori',   'icon' => 'tag'],
                ['route' => 'admin.reports.index', 'label' => 'Laporan Penipuan', 'icon' => 'flag'],
                ['route' => 'admin.withdrawals', 'label' => 'Penarikan Dana', 'icon' => 'landmark'],
            ];
            @endphp
            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition
                    {{ request()->routeIs($item['route']) ? 'bg-blue-600 text-white shadow-lg' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                {{ $item['label'] }}
            </a>
            @endforeach

            <div class="pt-4 mt-4 border-t border-slate-800">
                <a href="{{ route('home') }}" target="_blank"
                    class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition">
                    <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                    Lihat Marketplace
                </a>
            </div>
        </nav>

        <div class="px-3 py-4 border-t border-slate-800">
            <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-slate-900 mb-2">
                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-200 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">Administrator</p>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition mb-1">
                <i data-lucide="user-circle" class="w-4 h-4"></i>
                Profil Saya
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800 hover:text-red-400 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 overflow-y-auto">
        <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between sticky top-0 z-10 shadow-xs">
            <h1 class="text-base font-bold text-slate-900 flex items-center gap-2">
                @yield('page-title', 'Dashboard')
            </h1>
            <div class="flex items-center gap-2 text-sm text-slate-400">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                {{ now()->format('l, d F Y') }}
            </div>
        </header>

        <main class="p-8">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-3">
                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0 text-green-500"></i>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 text-red-500"></i>
                {{ session('error') }}
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script>lucide.createIcons();</script>
</body>
</html>
