@extends('layouts.app')
@section('title', 'Ajukan Produk - BekasMarket')
@section('content')

<div class="max-w-3xl mx-auto py-6 sm:py-12">
    <div class="mb-10 px-2 flex items-center justify-between">
        <div class="min-w-0">
            <a href="{{ route('penjual.dashboard') }}" class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-1.5 hover:text-blue-600 transition mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Dashboard
            </a>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Ajukan Produk Baru</h1>
            <p class="text-slate-500 text-sm mt-1">Isi detail barang bekas yang ingin Anda jual hari ini.</p>
        </div>
        <div class="hidden sm:block w-16 h-16 bg-blue-50 rounded-3xl flex items-center justify-center">
            <i data-lucide="package-plus" class="w-8 h-8 text-blue-600"></i>
        </div>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-100 text-red-600 p-6 rounded-[2rem] mb-8 text-xs font-black uppercase tracking-widest leading-relaxed">
        <p class="mb-2 flex items-center gap-2 underline decoration-2"><i data-lucide="alert-circle" class="w-4 h-4"></i> Mohon Perbaiki:</p>
        <ul class="list-disc list-inside opacity-80">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-xl overflow-hidden mb-12">
        <form method="POST" action="{{ route('penjual.products.store') }}" enctype="multipart/form-data" class="divide-y divide-slate-100">
            @csrf
            
            {{-- Bagian Utama --}}
            <div class="p-8 sm:p-10 space-y-8">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Nama Produk Barang Bekas</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-base font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                        placeholder="Misal: iPhone 13 Pro Max Biru Sierra">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Kategori Produk</label>
                        <select name="category_id" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Kondisi Barang</label>
                        <select name="condition" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 text-sm font-bold text-slate-900 focus:ring-4 focus:ring-blue-500/10 outline-none transition appearance-none cursor-pointer">
                            <option value="">Pilih Kondisi</option>
                            <option value="Baru" {{ old('condition') == 'Baru' ? 'selected' : '' }}>Baru</option>
                            <option value="Seperti Baru" {{ old('condition') == 'Seperti Baru' ? 'selected' : '' }}>Seperti Baru</option>
                            <option value="Bagus" {{ old('condition') == 'Bagus' ? 'selected' : '' }}>Bagus</option>
                            <option value="Cukup Bagus" {{ old('condition') == 'Cukup Bagus' ? 'selected' : '' }}>Cukup Bagus</option>
                            <option value="Perlu Perbaikan" {{ old('condition') == 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Harga Jual (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-6 top-1/2 -translate-y-1/2 font-black text-slate-400">Rp</span>
                        <input type="number" name="price" value="{{ old('price') }}" required min="0"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-14 pr-6 py-4 text-xl font-black text-blue-600 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition"
                            placeholder="0">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 ml-1">Deskripsi & Kelengkapan</label>
                    <textarea name="description" rows="6" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-3xl px-6 py-5 text-sm font-bold text-slate-800 placeholder-slate-400 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition resize-none leading-relaxed"
                        placeholder="Ceritakan detail barangnya... (Minus, kelengkapan box, dll)">{{ old('description') }}</textarea>
                </div>
            </div>

            {{-- Bagian Upload Foto --}}
            <div class="p-8 sm:p-10 bg-slate-50/50">
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 ml-1 text-center">Foto Produk (Maks 5 Foto)</label>
                
                <div class="relative group">
                    <input type="file" id="photos" name="photos[]" multiple accept="image/*" class="hidden" onchange="previewPhotos(this)">
                    <div class="border-4 border-dashed border-slate-200 rounded-[2rem] p-12 text-center group-hover:border-blue-400 group-hover:bg-blue-50/50 transition-all duration-300 cursor-pointer flex flex-col items-center" 
                         onclick="document.getElementById('photos').click()">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                             <i data-lucide="image-plus" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <p class="text-sm font-black text-slate-500 uppercase tracking-wider mb-2">Pilih Foto Menarik</p>
                        <p class="text-[10px] text-slate-400 font-bold max-w-[200px]">Format file JPG, PNG, atau WebP. Maksimal 2MB per foto.</p>
                    </div>
                </div>

                <div id="photoPreview" class="grid grid-cols-3 sm:grid-cols-5 gap-4 mt-8"></div>
            </div>

            {{-- Footer Action --}}
            <div class="p-8 sm:p-10 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-4">
                 <button type="submit"
                    class="w-full sm:flex-1 bg-slate-900 text-white py-5 rounded-2xl font-black text-base shadow-2xl shadow-slate-200 hover:bg-black transition transform active:scale-[0.98] flex items-center justify-center gap-3">
                    <i data-lucide="check-circle" class="w-6 h-6"></i> Ajukan Produk Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewPhotos(input) {
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    Array.from(input.files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => {
            const container = document.createElement('div');
            container.className = 'aspect-square rounded-2xl overflow-hidden border-2 border-white shadow-md relative group';
            
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'w-full h-full object-cover transition-transform group-hover:scale-110';
            
            container.appendChild(img);
            preview.appendChild(container);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endsection
