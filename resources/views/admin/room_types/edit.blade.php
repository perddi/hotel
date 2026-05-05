@extends('layouts.admin')

@section('header', 'Edit Tipe Kamar')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.room-types.update', $roomType) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Tipe</label>
                <input type="text" name="name" id="name" value="{{ old('name', $roomType->name) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Harga per Malam (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', (int)$roomType->price) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">{{ old('description', $roomType->description) }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.room-types.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Perbarui</button>
            </div>
        </form>
    </div>
@endsection
