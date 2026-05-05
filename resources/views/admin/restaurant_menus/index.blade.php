@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center w-full">
        <span>Menu Restoran</span>
        <a href="{{ route('admin.restaurant-menus.create') }}" class="bg-brand-light hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Menu
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium">
                    <th class="px-6 py-4">Foto</th>
                    <th class="px-6 py-4">Nama Menu</th>
                    <th class="px-6 py-4">Waktu Makan</th>
                    <th class="px-6 py-4">Jenis Hidangan</th>
                    <th class="px-6 py-4">Harga</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($menus as $menu)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            @if($menu->foto_url)
                                <img src="{{ $menu->foto_url }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded object-cover">
                            @else
                                <div class="w-12 h-12 rounded bg-slate-200 flex items-center justify-center text-slate-400 text-xs">No Img</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-800 font-semibold">{{ $menu->name }}<br><span class="text-xs font-normal text-slate-500">{{ Str::limit($menu->description, 50) }}</span></td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-light/10 text-brand-dark capitalize">
                                {{ str_replace('_', ' ', $menu->meal_time) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 capitalize">
                                {{ str_replace('_', ' ', $menu->item_type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-medium">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.restaurant-menus.edit', $menu) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                            <form action="{{ route('admin.restaurant-menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada menu restoran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
