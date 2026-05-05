@extends('layouts.admin')

@section('header', 'Tambah Menu Restoran')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.restaurant-menus.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Menu</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light" placeholder="Contoh: Nasi Goreng Spesial">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="meal_time" class="block text-sm font-medium text-slate-700 mb-1">Waktu Makan</label>
                    <select name="meal_time" id="meal_time" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                        <option value="makan_pagi">Makan Pagi</option>
                        <option value="makan_siang">Makan Siang</option>
                        <option value="makan_malam">Makan Malam</option>
                    </select>
                </div>
                <div>
                    <label for="item_type" class="block text-sm font-medium text-slate-700 mb-1">Jenis Hidangan</label>
                    <select name="item_type" id="item_type" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                        <option value="makanan_berat">Makanan Berat</option>
                        <option value="minuman">Minuman</option>
                        <option value="dessert">Dessert</option>
                        <option value="buah_buahan">Buah-buahan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price') }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light" placeholder="Contoh: 45000">
            </div>

            <div>
                <label for="foto_url" class="block text-sm font-medium text-slate-700 mb-1">URL Foto (Opsional)</label>
                <input type="text" name="foto_url" id="foto_url" value="{{ old('foto_url') }}" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light" placeholder="https://example.com/image.jpg">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">{{ old('description') }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.restaurant-menus.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Simpan Menu</button>
            </div>
        </form>
    </div>
@endsection
