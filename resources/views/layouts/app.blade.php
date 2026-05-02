<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BekasMarket - Jual Beli Barang Bekas Aman')</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        [data-lucide] { display: inline-block; vertical-align: middle; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased" x-data="{ mobileMenu: false }">

    {{-- Navbar Responsive --}}
    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-[100]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                {{-- Logo --}}
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform">
                            <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                        </div>
                        <span class="text-xl font-black text-slate-900 tracking-tight hidden xs:block">BekasMarket</span>
                    </a>
                </div>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('home') }}" class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Beranda</a>
                    @auth
                        {{-- Notifications --}}
                        <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 border-2 border-white rounded-full flex items-center justify-center">
                                    <span class="text-[8px] font-black text-white">{{ auth()->user()->unreadNotifications->count() }}</span>
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('chat.index') }}" class="relative p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition">
                            <i data-lucide="message-square" class="w-6 h-6"></i>
                            {{-- Titik Chat Aktif (Disederhanakan) --}}
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-blue-500 border-2 border-white rounded-full"></span>
                        </a>

                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-2 p-1 bg-slate-50 border border-slate-200 rounded-full hover:bg-slate-100 transition pr-3">
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xs">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="text-xs font-bold text-slate-700 hidden lg:block">{{ auth()->user()->name }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 transition" :class="open ? 'rotate-180' : ''"></i>
                            </button>
                            
                            <div x-show="open" x-cloak x-transition.origin.top.right 
                                 class="absolute right-0 mt-3 w-56 bg-white border border-slate-200 rounded-2xl shadow-xl py-2 z-50">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="shield-check" class="w-4 h-4 text-blue-500"></i> Admin Panel
                                    </a>
                                @endif
                                <a href="{{ route('orders.history') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                    <i data-lucide="shopping-bag" class="w-4 h-4 text-slate-400"></i> Pesanan Saya
                                </a>
                                @if(auth()->user()->role === 'penjual')
                                    <a href="{{ route('penjual.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="store" class="w-4 h-4 text-slate-400"></i> Dashboard Penjual
                                    </a>
                                @endif
                                @if(auth()->user()->role === 'kurir')
                                    <a href="{{ route('kurir.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="truck" class="w-4 h-4 text-slate-400"></i> Dashboard Kurir
                                    </a>
                                @endif
                                <a href="{{ route('wallet.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
                                    <i data-lucide="wallet" class="w-4 h-4 text-slate-400"></i> Saldo & Dompet
                                </a>
                                <div class="h-px bg-slate-100 my-2 mx-4"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-3">
                            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-blue-600 px-4">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-blue-200 hover:bg-blue-700 transition">Daftar</a>
                        </div>
                    @endauth
                </div>

                {{-- Mobile Toggle --}}
                <div class="flex md:hidden items-center gap-3">
                    @auth
                        {{-- Mobile Notif --}}
                        <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-600 bg-slate-100 rounded-xl">
                            <i data-lucide="bell" class="w-6 h-6"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 border-2 border-white rounded-full flex items-center justify-center">
                                    <span class="text-[9px] font-black text-white">{{ auth()->user()->unreadNotifications->count() }}</span>
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('chat.index') }}" class="relative p-2 text-slate-600 bg-slate-100 rounded-xl">
                            <i data-lucide="message-square" class="w-6 h-6"></i>
                        </a>
                    @endauth
                    <button @click="mobileMenu = !mobileMenu" class="p-2 bg-slate-100 rounded-xl text-slate-600 outline-none">
                        <i :data-lucide="mobileMenu ? 'x' : 'menu'" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Fullscreen Menu --}}
        <div x-show="mobileMenu" x-cloak x-transition.opacity 
             class="md:hidden fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm pt-16">
            <div x-show="mobileMenu" x-transition.origin.top.right 
                 class="bg-white w-full max-h-[90vh] overflow-y-auto rounded-b-[2.5rem] p-6 shadow-2xl">
                <div class="grid grid-cols-1 gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-4 p-4 bg-slate-50 border border-slate-100 rounded-2xl">
                        <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center"><i data-lucide="home" class="w-5 h-5 text-blue-600"></i></div>
                        <span class="font-extrabold text-slate-800">Beranda</span>
                    </a>

                    @auth
                        <div class="grid grid-cols-2 gap-4">
                            <a href="{{ route('orders.history') }}" class="flex flex-col items-center gap-3 p-5 bg-white border-2 border-slate-50 rounded-3xl shadow-xs">
                                <i data-lucide="shopping-bag" class="w-8 h-8 text-blue-500"></i>
                                <span class="text-xs font-black text-slate-700">Pesanan</span>
                            </a>
                            <a href="{{ route('wallet.index') }}" class="flex flex-col items-center gap-3 p-5 bg-white border-2 border-slate-50 rounded-3xl shadow-xs">
                                <i data-lucide="wallet" class="w-8 h-8 text-green-500"></i>
                                <span class="text-xs font-black text-slate-700">Dompet Kita</span>
                            </a>
                            @if(auth()->user()->role === 'penjual')
                            <a href="{{ route('penjual.dashboard') }}" class="col-span-2 flex items-center justify-between p-5 bg-indigo-600 rounded-3xl text-white shadow-lg shadow-indigo-100">
                                <div class="flex items-center gap-4 text-white">
                                    <i data-lucide="store" class="w-7 h-7"></i>
                                    <span class="font-bold">Dashboard Penjual</span>
                                </div>
                                <i data-lucide="chevron-right" class="w-5 h-5 opacity-50 text-white"></i>
                            </a>
                            @endif
                            @if(auth()->user()->role === 'kurir')
                            <a href="{{ route('kurir.dashboard') }}" class="col-span-2 flex items-center justify-between p-5 bg-amber-500 rounded-3xl text-white shadow-lg shadow-amber-100">
                                <div class="flex items-center gap-4 text-white">
                                    <i data-lucide="truck" class="w-7 h-7"></i>
                                    <span class="font-bold">Dashboard Kurir</span>
                                </div>
                                <i data-lucide="chevron-right" class="w-5 h-5 opacity-50 text-white"></i>
                            </a>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-6 border-t border-slate-100">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-red-50 text-red-600 rounded-2xl font-black text-sm flex items-center justify-center gap-2">
                                <i data-lucide="log-out" class="w-5 h-5"></i> Keluar Sekarang
                            </button>
                        </form>
                    @else
                        <div class="space-y-3 pt-4">
                            <a href="{{ route('login') }}" class="block text-center w-full py-4 font-black border-2 border-slate-100 rounded-2xl text-slate-700">Masuk</a>
                            <a href="{{ route('register') }}" class="block text-center w-full py-4 font-black bg-blue-600 text-white rounded-2xl shadow-xl shadow-blue-100">Daftar Akun Baru</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="shopping-bag" class="w-6 h-6 text-white"></i>
                        </div>
                        <span class="text-2xl font-black text-slate-900 tracking-tight">BekasMarket</span>
                    </div>
                    <p class="text-slate-500 max-w-sm leading-relaxed">
                        Platform barang bekas nomor satu yang menghubungkan penjual dan pembeli dengan sistem pembayaran escrow yang aman dan terpercaya.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-6">Navigasi</h4>
                    <ul class="space-y-4 text-sm text-slate-500 font-medium">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-600 transition">Cari Barang</a></li>
                        <li><a href="{{ route('register.kurir') }}" class="hover:text-blue-600 transition">Gabung Kurir</a></li>
                        <li><a href="#" class="hover:text-blue-600 transition">Pusat Bantuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-6">Layanan</h4>
                    <ul class="space-y-4 text-sm text-slate-500 font-medium">
                        <li><a href="#" class="hover:text-blue-600 transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-blue-600 transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-blue-600 transition">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">© 2026 BekasMarket. Made with ❤️ for Indonesia.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-slate-400 hover:text-blue-600 transition"><i data-lucide="instagram" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-blue-600 transition"><i data-lucide="facebook" class="w-5 h-5"></i></a>
                    <a href="#" class="text-slate-400 hover:text-blue-600 transition"><i data-lucide="twitter" class="w-5 h-5"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>lucide.createIcons();</script>
</body>
</html>
