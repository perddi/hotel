@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center w-full">
        <span>Manajemen Tipe Kamar</span>
        <a href="{{ route('admin.room-types.create') }}" class="bg-brand-light hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Tipe Kamar
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium">
                    <th class="px-6 py-4">Nama Tipe</th>
                    <th class="px-6 py-4">Harga per Malam</th>
                    <th class="px-6 py-4">Deskripsi</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($roomTypes as $type)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-800 font-semibold">{{ $type->name }}</td>
                        <td class="px-6 py-4 text-slate-600">Rp {{ number_format($type->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-slate-500 text-sm truncate max-w-xs">{{ $type->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.room-types.edit', $type) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                            <form action="{{ route('admin.room-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tipe kamar ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada tipe kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
