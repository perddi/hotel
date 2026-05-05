@extends('layouts.admin')

@section('header', 'Edit Tamu')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.guests.update', $guest) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $guest->name) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $guest->email) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" id="password" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $guest->phone) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="identity_number" class="block text-sm font-medium text-slate-700 mb-1">No. Identitas</label>
                    <input type="text" name="identity_number" id="identity_number" value="{{ old('identity_number', $guest->identity_number) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
                <div>
                    <label for="photo_url" class="block text-sm font-medium text-slate-700 mb-1">URL Foto</label>
                    <input type="text" name="photo_url" id="photo_url" value="{{ old('photo_url', $guest->photo_url) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
                <textarea name="address" id="address" rows="3" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">{{ old('address', $guest->address) }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.guests.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Perbarui Tamu</button>
            </div>
        </form>
    </div>
@endsection
