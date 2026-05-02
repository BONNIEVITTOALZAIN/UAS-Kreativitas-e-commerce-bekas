@extends('layouts.app')
@section('title', 'Edit Produk - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto py-6 sm:py-12">
    <div class="mb-10 px-2 flex items-center justify-between">
        <div class="min-w-0">
            <a href="{{ route('penjual.dashboard') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5 hover:text-blue-600 transition mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Dashboard
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Posting Produk</h1>
            <p class="text-slate-500 text-sm mt-1">Perbarui detail barang dagangan Anda agar cepat terjual.</p>
        </div>
        <div class="hidden sm:block w-16 h-16 bg-blue-50 rounded-3xl flex items-center justify-center">
            <i data-lucide="edit-3" class="w-8 h-8 text-blue-600"></i>
        </div>
    </div>

    @if($product->status === 'rejected' && $product->rejection_reason)
    <div class="bg-red-50 border border-red-100 rounded-[2.5rem] p-8 mb-10 shadow-xl shadow-red-100/50">
        <div class="flex items-start gap-5">
            <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
            </div>
            <div class="min-w-0">
                <h3 class="font-black text-red-900 text-lg tracking-tight mb-1">Pengajuan Produk Ditolak</h3>
                <p class="text-red-700/80 text-sm leading-relaxed mb-4">"{{ $product->rejection_reason }}"</p>
                <div class="flex items-center gap-2 text-[10px] font-black text-red-400 uppercase tracking-widest bg-white/50 w-fit px-3 py-1.5 rounded-full">
                    <i data-lucide="info" class="w-3 h-3"></i> Mohon perbaiki dan ajukan ulang
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden mb-12">
        <form method="POST" action="{{ route('penjual.products.update', $product) }}" enctype="multipart/form-data" class="divide-y divide-slate-100">
            @csrf @method('PUT')
            
            <div class="p-8 sm:p-10 space-y-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-base font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Kategori</label>
                        <select name="category_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Kondisi</label>
                        <select name="condition" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                            @foreach(['Baru','Seperti Baru','Bagus','Cukup Bagus','Perlu Perbaikan'] as $c)
                                <option value="{{ $c }}" {{ old('condition', $product->condition) === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Harga Jual (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400">Rp</span>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-14 pr-6 py-4 text-xl font-black text-blue-600 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Deskripsi Lengkap</label>
                    <textarea name="description" rows="6" required minlength="20"
                        class="w-full bg-slate-50 border border-slate-200 rounded-3xl px-6 py-5 text-sm font-bold text-slate-800 placeholder-slate-400 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition resize-none leading-relaxed">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            {{-- Photos Management --}}
            <div class="p-8 sm:p-10 bg-slate-50/50 space-y-8">
                @if($product->photos && count($product->photos) > 0)
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 ml-1 text-center">Foto Terpasang (Centang untuk Hapus)</label>
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                        @foreach($product->photos as $idx => $photo)
                        <label class="relative aspect-square rounded-2xl overflow-hidden border-2 border-white shadow-md cursor-pointer group">
                            <img src="{{ asset('storage/' . $photo) }}" class="w-full h-full object-cover">
                            <input type="checkbox" name="delete_photos[]" value="{{ $idx }}" class="peer hidden">
                            <div class="absolute inset-0 bg-red-600/60 backdrop-blur-sm flex flex-col items-center justify-center text-white opacity-0 peer-checked:opacity-100 transition duration-300">
                                <i data-lucide="trash-2" class="w-8 h-8 mb-1"></i>
                                <span class="text-[8px] font-black uppercase tracking-widest">HAPUS</span>
                            </div>
                            <div class="absolute inset-0 border-4 border-red-500 opacity-0 peer-checked:opacity-100 transition duration-300 rounded-2xl"></div>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                @php $remaining = 5 - count($product->photos ?? []); @endphp
                @if($remaining > 0)
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 ml-1 text-center">Tambah Foto Baru (Maks {{ $remaining }})</label>
                    <div class="relative group">
                        <input type="file" id="newPhotos" name="photos[]" multiple accept="image/*" class="hidden" onchange="previewPhotos(this)">
                        <div class="border-4 border-dashed border-slate-200 rounded-[2rem] p-10 text-center group-hover:border-blue-400 group-hover:bg-blue-50/50 transition-all cursor-pointer" onclick="document.getElementById('newPhotos').click()">
                            <i data-lucide="image-plus" class="w-8 h-8 text-blue-400 mx-auto mb-2 group-hover:scale-110 transition-transform"></i>
                            <p class="text-xs font-black text-slate-500 uppercase tracking-wider">Unggah Foto Baru</p>
                        </div>
                    </div>
                    <div id="photoPreview" class="grid grid-cols-3 sm:grid-cols-5 gap-4 mt-8"></div>
                </div>
                @endif
            </div>

            {{-- Submit Footer --}}
            <div class="p-8 sm:p-10 flex gap-4">
                 <button type="submit" class="flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-slate-200 hover:bg-black transition transform active:scale-[0.98] flex items-center justify-center gap-3">
                    <i data-lucide="save" class="w-6 h-6"></i> Simpan Perubahan
                </button>
                <a href="{{ route('penjual.dashboard') }}" class="px-8 bg-white border border-slate-200 text-slate-400 rounded-2xl flex items-center justify-center font-black text-sm uppercase tracking-widest hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhotos(input) {
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const container = document.createElement('div');
            container.className = 'aspect-square rounded-2xl overflow-hidden border-2 border-white shadow-md';
            container.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            preview.appendChild(container);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection
