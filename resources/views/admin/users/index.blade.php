@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('content')

{{-- Search & Filter --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 mb-8">
    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col lg:flex-row lg:items-end gap-5">
        <div class="flex-1">
            <label class="block text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest ml-1">Cari Pengguna</label>
            <div class="relative">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau email..."
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-4 py-3 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
            </div>
        </div>
        <div class="w-full lg:w-48">
            <label class="block text-[10px] font-black text-slate-400 mb-2 uppercase tracking-widest ml-1">Role Akun</label>
            <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition">
                <option value="">Semua Role</option>
                <option value="admin"   {{ request('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
                <option value="penjual" {{ request('role') === 'penjual' ? 'selected' : '' }}>Penjual</option>
                <option value="pembeli" {{ request('role') === 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                <option value="kurir"   {{ request('role') === 'kurir'   ? 'selected' : '' }}>Kurir</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 lg:flex-none inline-flex items-center justify-center gap-2 bg-blue-600 text-white px-8 py-3 rounded-2xl text-sm font-black shadow-lg shadow-blue-100 hover:bg-blue-700 transition">
                <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Filter
            </button>
            @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users') }}" class="inline-flex items-center justify-center w-12 h-12 bg-slate-100 text-slate-500 rounded-2xl hover:bg-slate-200 transition">
                <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Content Table / Cards --}}
<div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden mb-12">
    {{-- Desktop Header --}}
    <div class="hidden md:block">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest">Informasi User</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Role</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Bergabung</th>
                    <th class="px-8 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Kelola</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50/50 transition group">
                    <td class="px-8 py-5">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center text-blue-700 font-black text-lg shadow-sm">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-black text-slate-900 group-hover:text-blue-600 transition">{{ $user->name }}</p>
                                <p class="text-xs text-slate-400 font-medium">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border
                            {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-600 border-purple-100' : 
                               ($user->role === 'penjual' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 text-slate-500 border-slate-200') }}">
                            <i data-lucide="{{ $user->role === 'admin' ? 'shield-check' : ($user->role === 'penjual' ? 'store' : 'user') }}" class="w-3 h-3"></i>
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-center">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">{{ $user->created_at->format('d M Y') }}</p>
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('admin.users.edit', $user) }}" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-blue-600 shadow-sm transition">
                                <i data-lucide="edit-3" class="w-4 h-4"></i>
                            </a>
                            @if(auth()->id() !== $user->id)
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Yakin ingin hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-red-500 shadow-sm transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-8 py-20 text-center text-slate-300 italic font-medium">Tidak ada data pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden divide-y divide-slate-100">
        @foreach($users as $user)
        <div class="p-6 space-y-5">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-[1.25rem] bg-slate-100 flex items-center justify-center text-slate-400 font-black text-xl">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-black text-slate-900 truncate tracking-tight">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-400 font-medium truncate">{{ $user->email }}</p>
                    <div class="flex items-center gap-2 mt-2">
                         <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest border
                            {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-600 border-purple-100' : 'bg-blue-50 text-blue-600 border-blue-100' }}">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="flex gap-2 pt-2">
                <a href="{{ route('admin.users.edit', $user) }}" class="flex-1 bg-white border border-slate-200 py-3 rounded-2xl text-xs font-black text-slate-600 text-center flex items-center justify-center gap-2">
                    <i data-lucide="edit-3" class="w-4 h-4 text-slate-300"></i> EDIT
                </a>
                @if(auth()->id() !== $user->id)
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full bg-white border border-slate-200 py-3 rounded-2xl text-xs font-black text-red-500 text-center flex items-center justify-center gap-2">
                        <i data-lucide="trash-2" class="w-4 h-4 text-red-300"></i> HAPUS
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    <div class="px-8 py-6 bg-slate-50/30 border-t border-slate-100">
        {{ $users->links() }}
    </div>
</div>

@endsection
