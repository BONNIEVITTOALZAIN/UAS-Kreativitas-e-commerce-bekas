@extends('layouts.admin')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna Baru')
@section('content')

<div class="max-w-lg mx-auto bg-white rounded-2xl border border-slate-200 shadow-xs p-8">
    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
            <input type="password" name="password" required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Role</label>
            <select name="role" required class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition text-sm bg-white">
                <option value="pembeli" {{ old('role') == 'pembeli' ? 'selected' : '' }}>Pembeli</option>
                <option value="penjual" {{ old('role') == 'penjual' ? 'selected' : '' }}>Penjual</option>
                <option value="admin"   {{ old('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.users') }}" class="flex-1 text-center py-3 rounded-xl border border-slate-300 text-slate-600 font-semibold hover:bg-slate-50 transition text-sm">Batal</a>
            <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 transition text-sm">Simpan</button>
        </div>
    </form>
</div>
@endsection
