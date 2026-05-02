@extends('layouts.app')
@section('title', 'Pesan Saya - BekasMarket')
@section('content')

<div class="mb-8 px-1">
    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Pesan Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Obrolan transaksi dengan para pembeli & penjual.</p>
</div>

<div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden mb-12">
    @if($conversations->isEmpty())
    <div class="text-center py-24 flex flex-col items-center gap-4 text-slate-400">
        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center">
            <i data-lucide="message-square" class="w-10 h-10 text-slate-200"></i>
        </div>
        <div class="space-y-1">
            <p class="font-black text-slate-800 text-lg tracking-tight">Belum ada obrolan</p>
            <p class="text-xs font-medium max-w-xs mx-auto text-slate-400 leading-relaxed">Mulai chat dengan klik tombol "Chat Penjual" di halaman produk pilihanmu.</p>
        </div>
        <a href="{{ route('home') }}" class="mt-4 inline-flex items-center gap-3 bg-blue-600 text-white px-8 py-3 rounded-2xl font-black text-sm shadow-xl shadow-blue-100 hover:bg-blue-700 transition">
            Jelajahi Produk
        </a>
    </div>
    @else
    <ul class="divide-y divide-slate-100">
        @foreach($conversations as $conv)
        @php
            $me = auth()->user();
            $partner = $me->id === $conv->buyer_id ? $conv->seller : $conv->buyer;
            $last = $conv->lastMessage;
            $unread = $conv->unreadCount($me->id);
        @endphp
        <li>
            <a href="{{ route('chat.show', $conv) }}" class="flex items-center gap-4 px-6 py-6 hover:bg-slate-50 transition-all duration-300 relative group">
                {{-- Border Indicator for Unread --}}
                @if($unread > 0)
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-600"></div>
                @endif

                {{-- Avatar --}}
                <div class="relative shrink-0">
                    <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-700 font-extrabold text-xl group-hover:scale-105 transition-transform duration-300">
                        {{ strtoupper(substr($partner->name, 0, 1)) }}
                    </div>
                    @if($unread > 0)
                    <div class="absolute -top-1.5 -right-1.5 min-w-[22px] h-[22px] px-1.5 bg-red-500 border-2 border-white rounded-full flex items-center justify-center shadow-lg">
                        <span class="text-white text-[9px] font-black">{{ $unread > 9 ? '9+' : $unread }}</span>
                    </div>
                    @endif
                </div>

                {{-- Info Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-baseline justify-between gap-4 mb-0.5">
                        <p class="font-black text-slate-900 truncate tracking-tight text-base">{{ $partner->name }}</p>
                        @if($last)
                        <span class="text-[10px] font-bold text-slate-400 shrink-0 uppercase tracking-tighter">{{ $last->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    
                    <p class="text-[10px] font-black text-blue-500 truncate mb-1.5 uppercase tracking-widest flex items-center gap-1.5">
                        <i data-lucide="package" class="w-3 h-3 text-slate-300"></i>
                        {{ $conv->product->name }}
                    </p>

                    @if($last)
                    <p class="text-sm truncate font-medium {{ $unread > 0 ? 'text-slate-900 font-bold' : 'text-slate-500' }}">
                        @if($last->sender_id === $me->id) <span class="text-slate-400 text-xs">Anda: </span> @endif
                        {{ $last->body }}
                    </p>
                    @else
                    <p class="text-xs italic text-slate-300 font-medium">Belum ada pesan terkirim.</p>
                    @endif
                </div>

                <i data-lucide="chevron-right" class="w-5 h-5 text-slate-200 shrink-0 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </li>
        @endforeach
    </ul>
    <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
        {{ $conversations->links() }}
    </div>
    @endif
</div>
@endsection
