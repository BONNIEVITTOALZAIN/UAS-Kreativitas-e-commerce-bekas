@extends('layouts.app')
@section('title', 'Notifikasi Saya - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="bell" class="w-7 h-7 text-blue-600"></i>
                Notifikasi
            </h1>
            <p class="text-slate-500 text-sm mt-1">Pembaruan aktivitas dan status produk Anda.</p>
        </div>
        @if($notifications->count() > 0)
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 px-4 py-2 rounded-xl hover:bg-blue-100 transition flex items-center gap-1.5">
                <i data-lucide="check-check" class="w-4 h-4"></i> Tandai semua dibaca
            </button>
        </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        @if($notifications->isEmpty())
        <div class="py-16 text-center flex flex-col items-center">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                <i data-lucide="bell-off" class="w-8 h-8 text-slate-300"></i>
            </div>
            <p class="font-semibold text-slate-700">Belum ada notifikasi.</p>
            <p class="text-slate-400 text-sm mt-1">Anda akan mendapat pemberitahuan ada aktivitas baru.</p>
        </div>
        @else
        <ul class="divide-y divide-slate-100">
            @foreach($notifications as $notification)
            @php $data = $notification->data; @endphp
            <li class="relative p-5 sm:p-6 transition hover:bg-slate-50 {{ is_null($notification->read_at) ? 'bg-blue-50/30' : '' }}">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full shrink-0 flex items-center justify-center 
                        {{ ($data['status'] ?? '') === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                        <i data-lucide="{{ $data['icon'] ?? 'bell' }}" class="w-5 h-5"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-sm font-bold text-slate-900 {{ is_null($notification->read_at) ? 'text-blue-900' : '' }}">
                                {{ $data['title'] ?? 'Pemberitahuan' }}
                            </p>
                            <span class="text-xs text-slate-400 shrink-0 mt-0.5">{{ $notification->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-slate-600 mt-1">{{ $data['message'] ?? '' }}</p>
                        @if(isset($data['reason']) && $data['reason'])
                        <div class="mt-2 p-3 bg-red-50 border border-red-100 rounded-xl text-xs text-red-700 border-l-4 border-l-red-500">
                            <strong>Alasan:</strong> {{ $data['reason'] }}
                        </div>
                        @endif
                        
                        <div class="mt-3 flex items-center gap-3">
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-800 transition">
                                    Lihat Detail &rarr;
                                </button>
                            </form>
                            @if(is_null($notification->read_at))
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            @endif
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        <div class="p-4 border-t border-slate-100">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>

@endsection
