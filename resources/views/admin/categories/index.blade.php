@extends('layouts.admin')
@section('title', 'Manajemen Kategori')
@section('page-title', 'Kategori')
@section('content')

<div class="mb-10 px-1">
    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Kategori Produk</h1>
    <p class="text-slate-500 text-sm mt-1">Kelola pembagian departemen barang untuk memudahkan pencarian.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    {{-- Add Category Form --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl p-8 h-fit animate-in fade-in slide-in-from-left-4 duration-500">
        <h2 class="font-black text-slate-900 mb-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                 <i data-lucide="plus-square" class="w-5 h-5 text-blue-600"></i>
            </div>
            Tambah Baru
        </h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                    placeholder="Contoh: Elektronik">
            </div>
            @error('name')
            <p class="text-red-600 text-[10px] font-black uppercase tracking-widest flex items-center gap-2 px-1">
                <i data-lucide="alert-circle" class="w-4 h-4"></i> {{ $message }}
            </p>
            @enderror
            <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-slate-200 hover:bg-black transition transform active:scale-95">
                Simpan Kategori
            </button>
        </form>
    </div>

    {{-- Categories List --}}
    <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden mb-12 animate-in fade-in slide-in-from-right-4 duration-500">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                 <i data-lucide="tag" class="w-5 h-5 text-slate-300"></i>
                <h2 class="font-black text-slate-900 uppercase tracking-widest text-xs">Daftar Kategori</h2>
            </div>
            <span class="bg-slate-100 text-slate-500 px-3 py-1 rounded-full text-[10px] font-black">{{ $categories->count() }} Total</span>
        </div>
        
        @if($categories->isEmpty())
        <div class="text-center py-20 flex flex-col items-center gap-4 text-slate-300">
            <i data-lucide="inbox" class="w-16 h-16"></i>
            <p class="font-black text-xs uppercase tracking-widest">Belum ada kategori terdaftar</p>
        </div>
        @else
        <ul class="divide-y divide-slate-50">
            @foreach($categories as $category)
            <li class="px-8 py-6 hover:bg-slate-50/50 transition duration-300 group" id="cat-{{ $category->id }}">
                <div class="flex items-center justify-between gap-4">
                    {{-- View Mode --}}
                    <div class="flex items-center gap-4 flex-1 min-w-0 catview-{{ $category->id }}">
                        <div class="w-12 h-12 bg-white border border-slate-100 rounded-2xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                            <i data-lucide="layers" class="w-5 h-5 text-blue-500"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="font-black text-slate-900 truncate tracking-tight text-base">{{ $category->name }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                 <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">{{ $category->products_count }} Tersedia</span>
                            </div>
                        </div>
                    </div>

                    {{-- Edit Mode (Hidden by default) --}}
                    <form method="POST" action="{{ route('admin.categories.update', $category) }}"
                        class="flex-1 hidden catedit-{{ $category->id }} animate-in zoom-in-95 duration-200">
                        @csrf @method('PUT')
                        <div class="flex items-center gap-2">
                            <input type="text" name="name" value="{{ $category->name }}" required
                                class="flex-1 bg-white border border-blue-400 rounded-xl px-4 py-2.5 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-100 outline-none">
                            <button type="submit" class="w-10 h-10 bg-green-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-green-100">
                                <i data-lucide="check" class="w-5 h-5"></i>
                            </button>
                            <button type="button" onclick="cancelEdit({{ $category->id }})"
                                class="w-10 h-10 bg-slate-100 text-slate-500 rounded-xl flex items-center justify-center">
                                <i data-lucide="x" class="w-5 h-5"></i>
                            </button>
                        </div>
                    </form>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2 shrink-0 camview-{{ $category->id }}">
                        <button type="button" onclick="startEdit({{ $category->id }})"
                            class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-blue-600 shadow-sm transition">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                        
                        @if($category->products_count === 0)
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2.5 bg-white border border-slate-200 rounded-xl text-slate-400 hover:text-red-500 shadow-sm transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        @endif
    </div>
</div>

<script>
function startEdit(id) {
    document.querySelector('.catview-' + id).classList.add('hidden');
    document.querySelector('.catedit-' + id).classList.remove('hidden');
    document.querySelector('.camview-' + id).classList.add('hidden');
}
function cancelEdit(id) {
    document.querySelector('.catview-' + id).classList.remove('hidden');
    document.querySelector('.catedit-' + id).classList.add('hidden');
    document.querySelector('.camview-' + id).classList.remove('hidden');
}
</script>
@endsection
