@extends('layouts.admin')

@section('header', 'Tambah Tipe Kamar')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.room-types.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Tipe</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light" placeholder="Contoh: Deluxe Room">
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Harga per Malam (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light" placeholder="Contoh: 750000">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.room-types.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Simpan</button>
            </div>
        </form>
    </div>
@endsection
