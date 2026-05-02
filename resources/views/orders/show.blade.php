@extends('layouts.app')
@section('title', 'Detail Pesanan - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto py-8 sm:py-12">
    <div class="mb-8 px-2">
        <a href="{{ route('orders.history') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5 hover:text-blue-600 transition mb-3">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Riwayat Pesanan
        </a>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Status Pesanan</h1>
        <p class="text-slate-500 text-sm mt-1">Nomor Transaksi: <span class="font-black text-slate-700 tracking-tighter">{{ $order->order_number }}</span></p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-100 text-green-600 p-5 rounded-3xl mb-8 text-xs font-black uppercase tracking-widest flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 gap-8">
        {{-- Status Progress --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl p-8 sm:p-10 relative overflow-hidden">
            {{-- Background Icon Decor --}}
            <div class="absolute -top-6 -right-6 opacity-5 rotate-12">
                <i data-lucide="box" class="w-40 h-40"></i>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-4 mb-10">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-100">
                        @php
                            $statusIcons = [
                                'pending'   => 'clock',
                                'paid'      => 'check-circle',
                                'processed' => 'package',
                                'shipping'  => 'truck',
                                'delivered' => 'home',
                                'completed' => 'shield-check',
                                'cancelled' => 'x-circle'
                            ];
                        @endphp
                        <i data-lucide="{{ $statusIcons[$order->status] ?? 'info' }}" class="w-7 h-7 text-white"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-1">Status Saat Ini</p>
                        <h2 class="text-2xl font-black text-slate-900 uppercase tracking-tight">{{ $order->status }}</h2>
                    </div>
                </div>

                {{-- Progress Bar Mobile (Vertical) / Desktop (Horizontal) --}}
                <div class="flex items-center justify-between gap-2">
                    @php
                        $steps = ['pending', 'paid', 'processed', 'shipping', 'delivered', 'completed'];
                        $currentIndex = array_search($order->status, $steps);
                    @endphp
                    @foreach($steps as $index => $step)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full {{ $index <= $currentIndex ? 'bg-blue-600 scale-125' : 'bg-slate-200' }} transition-all duration-500 mb-2"></div>
                            @if($index == $currentIndex)
                                <p class="text-[8px] font-black uppercase tracking-tighter text-blue-600 animate-pulse">{{ $step }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Product & Seller Info --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden">
            <div class="p-8 sm:p-10 divide-y divide-slate-100">
                <div class="pb-8 flex items-center gap-6">
                    <div class="w-24 h-24 rounded-2xl overflow-hidden bg-slate-50 shrink-0 border border-slate-100 shadow-sm">
                        <img src="{{ $order->product->photos ? asset('storage/' . $order->product->photos[0]) : 'https://via.placeholder.com/150' }}" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-1">{{ $order->product->category->name }}</p>
                        <h3 class="font-black text-slate-900 text-lg sm:text-xl truncate leading-tight">{{ $order->product->name }}</h3>
                        <p class="text-blue-600 font-extrabold text-lg mt-1 tracking-tighter">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="py-8 space-y-4">
                    <div class="flex items-center justify-between">
                         <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Penjual</p>
                         <p class="font-black text-slate-900 text-sm">{{ $order->product->user->name }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                         <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Transaksi</p>
                         <p class="font-bold text-slate-500 text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="pt-8">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Informasi Pengiriman</p>
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                        <div class="flex items-center gap-3 mb-3">
                             <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                 <i data-lucide="user" class="w-4 h-4 text-blue-600"></i>
                             </div>
                             <p class="font-black text-slate-900 text-sm">{{ $order->recipient_name }} <span class="text-slate-400 font-bold ml-1">({{ $order->recipient_phone }})</span></p>
                        </div>
                        <p class="text-xs font-bold text-slate-500 leading-relaxed ml-11">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            {{-- Mobile Footer Actions --}}
            <div class="p-8 sm:p-10 bg-slate-50/50 border-t border-slate-100">
                 @if($order->status === 'pending')
                    <button id="pay-button" class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-blue-100 hover:bg-blue-700 transition transform active:scale-[0.98] flex items-center justify-center gap-3">
                        <i data-lucide="credit-card" class="w-6 h-6"></i> Lanjutkan Pembayaran
                    </button>
                    
                    <form method="POST" action="{{ route('orders.simulate_paid', $order) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full bg-white border border-slate-200 text-slate-400 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition">
                            Simulasi Berhasil
                        </button>
                    </form>
                 @elseif($order->status === 'delivered')
                    <form method="POST" action="{{ route('orders.complete', $order) }}">
                        @csrf
                        <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-slate-200 hover:bg-black transition transform active:scale-[0.98] flex items-center justify-center gap-3">
                            <i data-lucide="check-circle" class="w-6 h-6"></i> Tandai Selesai
                        </button>
                    </form>
                 @endif

                 <a href="{{ route('chat.start', $order->product) }}" class="mt-4 w-full bg-white border border-slate-200 text-slate-600 py-4 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-2 hover:bg-slate-50 transition">
                    <i data-lucide="message-circle" class="w-4 h-4 text-blue-500"></i> Hubungi Penjual
                 </a>
            </div>
        </div>
    </div>
</div>

@if($order->status === 'pending' && $order->snap_token)
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script>
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('{{ $order->snap_token }}', {
            onSuccess: function (result) {
                window.location.href = "{{ route('orders.success', $order) }}";
            },
            onPending: function (result) {
                location.reload();
            },
            onError: function (result) {
                alert("Pembayaran Gagal!");
            }
        });
    });
</script>
@endif

@endsection
