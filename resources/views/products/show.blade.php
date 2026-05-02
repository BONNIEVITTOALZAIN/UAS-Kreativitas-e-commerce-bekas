@extends('layouts.app')

@section('title', $product->name . ' - BekasMarket')

{{-- SEO Meta Tags --}}
@section('meta')
<meta property="og:title" content="{{ $product->name }}">
<meta property="og:description" content="{{ Str::limit($product->description, 150) }}">
@if($product->photos && count($product->photos) > 0)
<meta property="og:image" content="{{ asset('storage/' . $product->photos[0]) }}">
@endif
<meta property="og:type" content="product">
@endsection

@section('content')

<div class="max-w-6xl mx-auto min-h-screen pb-20 overflow-y-visible">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-slate-500 font-medium mb-6">
        <a href="{{ route('home') }}" class="hover:text-blue-600 flex items-center gap-1"><i data-lucide="home" class="w-4 h-4"></i> Beranda</a>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-blue-600">{{ $product->category->name }}</a>
        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-300"></i>
        <span class="text-slate-800 line-clamp-1 break-all">{{ $product->name }}</span>
    </nav>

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

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs mb-8" x-data="{
        activePhoto: 0,
        photos: {{ json_encode($product->photos ?? []) }},
        isLightboxOpen: false,
        openLightbox(index) { this.activePhoto = index; this.isLightboxOpen = true; document.body.style.overflow = 'hidden'; },
        closeLightbox() { this.isLightboxOpen = false; document.body.style.overflow = ''; }
    }">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
            {{-- Photos (Left) --}}
            <div class="p-6 md:p-8 bg-slate-50/50 border-b md:border-b-0 md:border-r border-slate-100 flex flex-col items-center">
                <div class="w-full aspect-square bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-4 relative cursor-pointer group"
                     @click="photos.length > 0 && openLightbox(activePhoto)">
                    @if($product->photos && count($product->photos) > 0)
                        <img :src="'{{ asset('storage') }}/' + photos[activePhoto]" class="w-full h-full object-contain">
                        <div class="absolute inset-0 bg-black/0 hover:bg-black/5 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <div class="bg-white/90 backdrop-blur text-slate-900 px-4 py-2 rounded-2xl font-black text-[10px] uppercase tracking-widest flex items-center gap-2 shadow-xl">
                                <i data-lucide="maximize-2" class="w-4 h-4"></i> Perbesar
                            </div>
                        </div>
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-3">
                            <i data-lucide="image-off" class="w-16 h-16"></i>
                            <span class="text-sm font-medium text-slate-400">Tidak ada foto</span>
                        </div>
                    @endif
                    @if($product->status === 'sold')
                    <div class="absolute inset-0 bg-white/50 backdrop-blur-sm flex items-center justify-center z-10 pointer-events-none">
                        <span class="bg-slate-900 text-white px-6 py-2 rounded-full font-bold text-lg uppercase tracking-wider shadow-xl transform -rotate-12 outline outline-2 outline-white">TERJUAL</span>
                    </div>
                    @endif
                </div>
                
                @if($product->photos && count($product->photos) > 1)
                <div class="flex gap-3 overflow-x-auto w-full pb-2 px-1 snap-x">
                    <template x-for="(photo, index) in photos">
                        <button @click="activePhoto = index" 
                                class="relative w-24 h-24 rounded-2xl overflow-hidden shrink-0 border-2 transition-all duration-300 snap-center"
                                :class="activePhoto === index ? 'border-blue-600 shadow-xl scale-105' : 'border-slate-100 opacity-60 hover:opacity-100'">
                            <img :src="'{{ asset('storage') }}/' + photo" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
                @endif
            </div>

            {{-- Product Info (Right) --}}
            <div class="p-6 md:p-8 flex flex-col relative">
                <div class="flex items-start justify-between gap-4 mb-2">
                    <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-lg uppercase tracking-wider">
                        {{ $product->category->name }}
                    </span>
                    @auth
                        @if(auth()->id() !== $product->user_id)
                        @php $inWishlist = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                        <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                            @csrf
                            <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition border {{ $inWishlist ? 'border-pink-200 bg-pink-50 text-pink-500 hover:bg-pink-100' : 'border-slate-200 bg-white text-slate-400 hover:border-pink-300 hover:text-pink-500' }}" title="Tambah ke Wishlist">
                                <i data-lucide="heart" class="w-5 h-5 {{ $inWishlist ? 'fill-pink-500' : '' }}"></i>
                            </button>
                        </form>
                        @endif
                    @endauth
                </div>
                
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-4 leading-tight">{{ $product->name }}</h1>
                <p class="text-3xl md:text-4xl font-black text-blue-600 mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                {{-- Feature list --}}
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 grid grid-cols-2 gap-4 mb-8">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-1">Kondisi</p>
                        <p class="font-bold text-slate-800 flex items-center gap-1.5">
                            <i data-lucide="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i> {{ $product->condition }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-1">Status</p>
                        <p class="font-bold text-slate-800 flex items-center gap-1.5 object-cover">
                            <i data-lucide="{{ $product->status === 'sold' ? 'check-circle' : 'package' }}" class="w-4 h-4 {{ $product->status === 'sold' ? 'text-green-500' : 'text-blue-500' }}"></i> 
                            {{ $product->status === 'sold' ? 'Terjual' : 'Tersedia' }}
                        </p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-1">Diposting</p>
                        <p class="font-bold text-slate-800 flex items-center gap-1.5 object-cover">
                            <i data-lucide="calendar" class="w-4 h-4 text-slate-400"></i> {{ $product->created_at->format('d M Y') }}
                        </p>
                    </div>
                </div>

                {{-- Action Box --}}
                <div class="mt-auto space-y-6">
                    <div class="flex items-center justify-between gap-4 py-6 border-y border-slate-100">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white font-black text-xl shrink-0 shadow-lg shadow-blue-100">
                                {{ strtoupper(substr($product->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('seller.show', $product->user) }}" class="font-black text-slate-900 leading-none hover:text-blue-600 transition truncate block flex items-center gap-1">
                                    {{ $product->user->name }}
                                    <i data-lucide="verified" class="w-3.5 h-3.5 text-blue-500 fill-blue-500"></i>
                                </a>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Penjual Terpercaya</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @auth
                            @if(auth()->id() !== $product->user_id)
                                @if($product->status !== 'sold')
                                <a href="{{ route('orders.checkout', $product) }}" class="flex items-center justify-center gap-2 bg-blue-600 text-white py-4 rounded-2xl font-black text-base shadow-xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-95">
                                    <i data-lucide="shopping-cart" class="w-5 h-5"></i> Beli Sekarang
                                </a>
                                <a href="{{ route('chat.start', $product) }}" class="flex items-center justify-center gap-2 bg-white border-2 border-slate-100 text-slate-700 py-4 rounded-2xl font-black text-base hover:bg-slate-50 transition">
                                    <i data-lucide="message-circle" class="w-5 h-5"></i> Chat
                                </a>
                                @else
                                <button disabled class="sm:col-span-2 py-4 bg-slate-100 text-slate-400 rounded-2xl font-black cursor-not-allowed border border-slate-200 uppercase tracking-widest text-xs">Produk Sudah Terjual</button>
                                @endif
                            @else
                            <a href="{{ route('penjual.products.edit', $product) }}" class="sm:col-span-2 flex items-center justify-center gap-2 bg-slate-900 text-white py-4 rounded-2xl font-black text-base hover:bg-black transition">
                                <i data-lucide="edit-3" class="w-5 h-5"></i> Edit Produk Saya
                            </a>
                            @endif
                        @else
                        <a href="{{ route('login') }}" class="sm:col-span-2 flex items-center justify-center gap-2 bg-blue-600 text-white py-4 rounded-2xl font-black text-base shadow-xl shadow-blue-100 hover:bg-blue-700 transition">
                            <i data-lucide="log-in" class="w-5 h-5"></i> Login Untuk Membeli
                        </a>
                        @endauth
                    </div>
                </div>
                </div>
            </div>
        </div>
        
        {{-- Description Area --}}
        <div class="border-t border-slate-100 p-6 md:p-8 bg-white">
            <h2 class="font-extrabold text-lg text-slate-900 mb-4 flex items-center gap-2">
                <i data-lucide="file-text" class="w-5 h-5 text-blue-500"></i> Deskripsi Produk
            </h2>
            <div class="prose prose-slate max-w-none text-slate-600 text-sm leading-relaxed whitespace-pre-line border-l-4 border-slate-200 pl-4">
                {{ $product->description }}
            </div>
            
            {{-- Report Button Modal trigger --}}
            @auth
            @if(auth()->id() !== $product->user_id)
            <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end" x-data="{ openReport: false }">
                <button @click="openReport = true" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-red-500 transition">
                    <i data-lucide="flag" class="w-3.5 h-3.5"></i> Laporkan Produk
                </button>
                
                {{-- Modal Report --}}
                <template x-teleport="body">
                    <div x-show="openReport" style="display: none;" class="fixed inset-0 z-[150] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div x-show="openReport" x-transition.opacity class="fixed inset-0 bg-slate-900/75 backdrop-blur-sm transition-opacity" @click="openReport = false"></div>
                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            <div x-show="openReport" x-transition.scale class="relative z-10 inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-slate-100">
                                    <h3 class="text-lg leading-6 font-bold text-slate-900 flex items-center gap-2" id="modal-title">
                                        <i data-lucide="flag" class="w-5 h-5 text-red-500"></i> Laporkan Produk
                                    </h3>
                                </div>
                                <form method="POST" action="{{ route('products.report', $product) }}">
                                    @csrf
                                    <div class="p-6 space-y-4">
                                        <div>
                                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Alasan Pelanggaran</label>
                                            <select name="reason" required class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none">
                                                <option value="">Pilih Alasan...</option>
                                                <option value="Barang Palsu / Imitasi">Barang Palsu / Imitasi</option>
                                                <option value="Penipuan / Fraud">Penipuan / Fraud</option>
                                                <option value="Kategori Tidak Sesuai">Kategori Tidak Sesuai</option>
                                                <option value="Harga Tidak Wajar">Harga Tidak Wajar</option>
                                                <option value="Gambar Tidak Pantas">Gambar Tidak Pantas</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                                            <textarea name="description" required rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none resize-none" placeholder="Tuliskan mengapa produk ini melanggar aturan..."></textarea>
                                        </div>
                                    </div>
                                    <div class="bg-slate-50 px-4 py-4 sm:px-6 sm:flex sm:flex-row-reverse border-t border-slate-100 gap-2">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2.5 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:ml-3 sm:w-auto sm:text-sm">
                                            Kirim Laporan
                                        </button>
                                        <button type="button" @click="openReport = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2.5 bg-white text-base font-bold text-slate-700 hover:bg-slate-50 transition sm:mt-0 sm:w-auto sm:text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            @endif
            @endauth
        </div>

        {{-- Lightbox Modal --}}
        <template x-teleport="body">
            <div x-show="isLightboxOpen" style="display:none;" class="fixed inset-0 z-[150] bg-black/95 backdrop-blur-md flex items-center justify-center">
                <button @click="closeLightbox()" class="absolute top-6 right-6 text-white/50 hover:text-white transition group z-50">
                    <i data-lucide="x" class="w-10 h-10 group-hover:rotate-90 transition-transform duration-300"></i>
                </button>
                <div class="relative w-full max-w-5xl h-full p-4 flex items-center justify-center">
                    <template x-if="photos.length > 0">
                        <img :src="'{{ asset('storage') }}/' + photos[activePhoto]" class="max-w-full max-h-full object-contain shadow-2xl drop-shadow-2xl rounded-3xl">
                    </template>
                    <div class="absolute inset-x-0 bottom-4 sm:bottom-10 flex justify-center w-full pb-4">
                        <div class="bg-black/60 backdrop-blur border border-white/10 rounded-2xl p-2 flex gap-2">
                            <template x-for="(photo, index) in photos">
                                <button @click="activePhoto = index" class="w-14 h-14 rounded-lg overflow-hidden border-2 transition" :class="activePhoto === index ? 'border-white' : 'border-transparent opacity-50 hover:opacity-100'">
                                    <img :src="'/storage/' + photo" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Reviews Section --}}
    @if($product->status === 'sold')
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xs p-8 md:p-10 mb-8 relative overflow-visible" id="reviews">
        <h2 class="font-extrabold text-xl text-slate-900 mb-6 flex items-center gap-2">
            <i data-lucide="star" class="w-6 h-6 text-blue-500"></i> Ulasan Produk
        </h2>
        
        @auth
            @if(auth()->id() === $product->buyer_id && !$product->reviews()->where('user_id', auth()->id())->exists())
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 mb-8 text-center" x-data="{ openReview: false }">
                <div x-show="!openReview">
                    <h3 class="font-bold text-slate-800 mb-2">Terima kasih telah berbelanja!</h3>
                    <p class="text-sm text-slate-500 mb-4">Bagaimana pengalaman Anda membeli barang ini dari <strong>{{ $product->user->name }}</strong>?</p>
                    <button @click="openReview = true" class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition">
                        <i data-lucide="star" class="w-4 h-4"></i> Beri Ulasan Sekarang
                    </button>
                </div>
                <div x-show="openReview" x-cloak class="text-left max-w-xl mx-auto" x-transition>
                    <form method="POST" action="{{ route('products.review', $product) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Rating</label>
                            <div class="flex flex-row-reverse justify-end gap-1 group">
                                @for($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="peer hidden" required />
                                <label for="star{{ $i }}" class="cursor-pointer text-slate-300 peer-checked:text-amber-400 peer-checked:~label:text-amber-400 group-hover:peer-checked:text-slate-300 hover:text-amber-400 hover:~label:text-amber-400 transition">
                                    <i data-lucide="star" class="w-8 h-8 fill-current"></i>
                                </label>
                                @endfor
                            </div>
                            <style>
                                /* Workaround for CSS peer-level sibling matching from reverse order */
                                input:checked ~ label { color: #fbbf24; }
                                label:hover, label:hover ~ label { color: #fbbf24 !important; }
                            </style>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-1.5">Komentar (Opsional)</label>
                            <textarea name="comment" rows="3" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none resize-none" placeholder="Ceritakan kepuasan Anda tentang barang ini..."></textarea>
                        </div>
                        <div class="flex gap-2 justify-end">
                            <button type="button" @click="openReview = false" class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-200 rounded-xl transition">Batal</button>
                            <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition">Kirim Ulang</button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        @endauth

        @if($product->reviews && $product->reviews->count() > 0)
        <ul class="divide-y divide-slate-100">
            @foreach($product->reviews as $review)
            <li class="py-5 first:pt-0 last:pb-0">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold shrink-0">
                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-slate-900 text-sm">{{ $review->user->name }}</p>
                            <p class="text-xs text-slate-400">{{ $review->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex gap-0.5 mt-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'fill-amber-400 text-amber-400' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                        @if($review->comment)
                        <p class="text-sm text-slate-600 mt-2">"{{ $review->comment }}"</p>
                        @endif
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <div class="text-center py-10">
            <i data-lucide="message-square-off" class="w-10 h-10 text-slate-200 mx-auto mb-2"></i>
            <p class="text-slate-500">Belum ada ulasan untuk produk ini.</p>
        </div>
        @endif
    </div>
    @endif
    {{-- Sticky Mobile Bar --}}
    @if(auth()->id() !== $product->user_id && $product->status !== 'sold')
    <div class="sm:hidden fixed bottom-6 left-4 right-4 z-[90]">
        <div class="bg-white/90 backdrop-blur-xl p-3 rounded-[2.5rem] border border-white shadow-2xl flex items-center gap-3">
             <a href="{{ route('chat.start', $product) }}" class="w-14 h-14 bg-slate-100 text-slate-600 rounded-2xl flex items-center justify-center shrink-0">
                <i data-lucide="message-square" class="w-6 h-6"></i>
             </a>
             <a href="{{ route('orders.checkout', $product) }}" class="flex-1 bg-blue-600 text-white h-14 rounded-2xl flex items-center justify-center font-black text-sm tracking-wide shadow-lg shadow-blue-200">
                BELI SEKARANG
             </a>
        </div>
    </div>
    <div class="h-24 sm:hidden"></div> {{-- Spacer for sticky bar --}}
    @endif
</div>
@endsection
