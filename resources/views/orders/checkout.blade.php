@extends('layouts.app')
@section('title', 'Selesaikan Pembayaran - BekasMarket')
@section('content')

<div class="max-w-4xl mx-auto py-6 sm:py-10">
    <div class="mb-10 px-1">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Checkout</h1>
        <p class="text-slate-500 text-sm mt-1">Satu langkah lagi untuk mendapatkan barang impianmu.</p>
    </div>

    <div class="flex flex-col lg:flex-row gap-10">
        {{-- Main Form --}}
        <div class="flex-1 space-y-8">
            {{-- Ringkasan Mobile (Only visible on small screens at top) --}}
            <div class="lg:hidden bg-blue-600 rounded-[2rem] p-6 text-white shadow-xl shadow-blue-100 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-1">Total Tagihan</p>
                    <p class="text-2xl font-black">Rp {{ number_format($product->price + 20000, 0, ',', '.') }}</p>
                </div>
                <i data-lucide="shopping-cart" class="w-8 h-8 opacity-20"></i>
            </div>

            {{-- Form Alamat --}}
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/30 flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-5 h-5 text-blue-600"></i>
                    </div>
                    <h2 class="font-black text-slate-900 tracking-tight">Detail Pengiriman</h2>
                </div>
                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Nama Penerima</label>
                            <input type="text" id="recipient_name" value="{{ auth()->user()->name }}" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                            <input type="text" id="recipient_phone" value="{{ auth()->user()->phone }}" placeholder="08..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest ml-1">Alamat Lengkap Tujuan</label>
                        <textarea id="shipping_address" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition resize-none leading-relaxed">{{ auth()->user()->address }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="space-y-4">
                <button id="pay-button" class="w-full bg-blue-600 text-white py-5 rounded-[2rem] font-black text-lg shadow-2xl shadow-blue-200 hover:bg-blue-700 transition transform active:scale-[0.98] flex items-center justify-center gap-3">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                    Konfirmasi & Bayar
                </button>
                <div class="flex items-center justify-center gap-2 p-4 bg-slate-100/50 rounded-2xl border border-slate-100">
                    <i data-lucide="lock" class="w-4 h-4 text-slate-400"></i>
                    <p class="text-[10px] sm:text-xs text-slate-500 font-bold uppercase tracking-tighter">Pembayaran Aman via Escrow BekasMarket</p>
                </div>
            </div>
        </div>

        {{-- Desktop Summary Sidebar --}}
        <div class="hidden lg:block w-96 shrink-0">
            <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden sticky top-24">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 text-center">
                    <h2 class="font-black text-slate-900 uppercase tracking-widest text-xs">Ringkasan Pesanan</h2>
                </div>
                <div class="p-8">
                    <div class="flex gap-4 mb-8">
                        @if($product->photos && count($product->photos) > 0)
                            <img src="{{ asset('storage/' . $product->photos[0]) }}" class="w-20 h-20 rounded-2xl object-cover border border-slate-100 shadow-sm">
                        @endif
                        <div class="min-w-0">
                            <h3 class="text-sm font-black text-slate-900 line-clamp-2 leading-tight mb-1">{{ $product->name }}</h3>
                            <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">{{ $product->condition }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 pt-6 border-t border-slate-100">
                        <div class="flex justify-between text-xs font-bold text-slate-400 uppercase tracking-widest">
                            <span>Harga Barang</span>
                            <span class="text-slate-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs font-bold text-slate-400 uppercase tracking-widest">
                            <span>Biaya Pengiriman</span>
                            <span class="text-slate-900">Rp 20.000</span>
                        </div>
                        <div class="flex justify-between items-center pt-6 border-t border-slate-100">
                            <span class="text-xs font-black text-slate-900 uppercase tracking-wider">Total</span>
                            <span class="text-2xl font-black text-blue-600 tracking-tighter">Rp {{ number_format($product->price + 20000, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    document.getElementById('pay-button').onclick = function() {
        const btn = this;
        const name = document.getElementById('recipient_name').value;
        const phone = document.getElementById('recipient_phone').value;
        const addr = document.getElementById('shipping_address').value;

        if(!name || !phone || !addr) {
            alert('Mohon lengkapi informasi pengiriman!');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '<i data-lucide="loader-2" class="w-6 h-6 animate-spin"></i> Memproses...';
        lucide.createIcons();

        fetch("{{ route('orders.store', $product) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                recipient_name: name,
                recipient_phone: phone,
                shipping_address: addr
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.snap_token) {
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) { window.location.href = "{{ url('/pesanan/saya') }}?success=1"; },
                    onPending: function(result) { window.location.href = "{{ url('/pesanan/saya') }}"; },
                    onError: function(result) {
                        alert("Pembayaran gagal!");
                        location.reload();
                    },
                    onClose: function() {
                        btn.disabled = false;
                        btn.innerHTML = '<i data-lucide="shield-check" class="w-6 h-6"></i> Konfirmasi & Bayar';
                        lucide.createIcons();
                    }
                });
            } else {
                alert(data.error || "Terjadi kesalahan!");
                location.reload();
            }
        });
    };
</script>
@endsection
