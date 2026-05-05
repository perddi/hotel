@extends('layouts.admin')

@section('header', 'Edit Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-serif font-bold text-slate-800">Edit Data Pengguna</h2>
            <p class="text-slate-500 text-sm mt-1">Ubah peran (role) atau informasi login pengguna.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-2 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Alamat Email</label>
                <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 mb-2">Peran (Role)</label>
                <select name="role" id="role" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User (Pengunjung Biasa)</option>
                    <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="border-t border-slate-100 pt-6 mt-6">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Ubah Password (Opsional)</h3>
                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password Baru</label>
                        <input type="password" name="password" id="password" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border" placeholder="Kosongkan jika tidak ingin diubah">
                        @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border" placeholder="Ulangi password baru">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-8 py-3 bg-brand-light text-white font-medium rounded-lg hover:bg-brand-dark transition-colors shadow-md shadow-brand-light/20 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
