@extends('layouts.admin')

@section('header', 'Edit Menu Restoran')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.restaurant-menus.update', $restaurantMenu) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Menu</label>
                <input type="text" name="name" id="name" value="{{ old('name', $restaurantMenu->name) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="meal_time" class="block text-sm font-medium text-slate-700 mb-1">Waktu Makan</label>
                    <select name="meal_time" id="meal_time" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                        <option value="makan_pagi" {{ old('meal_time', $restaurantMenu->meal_time) == 'makan_pagi' ? 'selected' : '' }}>Makan Pagi</option>
                        <option value="makan_siang" {{ old('meal_time', $restaurantMenu->meal_time) == 'makan_siang' ? 'selected' : '' }}>Makan Siang</option>
                        <option value="makan_malam" {{ old('meal_time', $restaurantMenu->meal_time) == 'makan_malam' ? 'selected' : '' }}>Makan Malam</option>
                    </select>
                </div>
                <div>
                    <label for="item_type" class="block text-sm font-medium text-slate-700 mb-1">Jenis Hidangan</label>
                    <select name="item_type" id="item_type" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                        <option value="makanan_berat" {{ old('item_type', $restaurantMenu->item_type) == 'makanan_berat' ? 'selected' : '' }}>Makanan Berat</option>
                        <option value="minuman" {{ old('item_type', $restaurantMenu->item_type) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="dessert" {{ old('item_type', $restaurantMenu->item_type) == 'dessert' ? 'selected' : '' }}>Dessert</option>
                        <option value="buah_buahan" {{ old('item_type', $restaurantMenu->item_type) == 'buah_buahan' ? 'selected' : '' }}>Buah-buahan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', (int)$restaurantMenu->price) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="foto_url" class="block text-sm font-medium text-slate-700 mb-1">URL Foto (Opsional)</label>
                <input type="text" name="foto_url" id="foto_url" value="{{ old('foto_url', $restaurantMenu->foto_url) }}" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">{{ old('description', $restaurantMenu->description) }}</textarea>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.restaurant-menus.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Perbarui Menu</button>
            </div>
        </form>
    </div>
@endsection
