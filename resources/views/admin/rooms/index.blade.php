@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center w-full">
        <span>Manajemen Kamar</span>
        <a href="{{ route('admin.rooms.create') }}" class="bg-brand-light hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Kamar
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium">
                    <th class="px-6 py-4">Nomor Kamar</th>
                    <th class="px-6 py-4">Lantai</th>
                    <th class="px-6 py-4">Tipe Kamar</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rooms as $room)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-slate-800 font-semibold">{{ $room->room_number }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $room->floor ?? '-' }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $room->roomType->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($room->status === 'available')
                                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">Tersedia</span>
                            @elseif($room->status === 'occupied')
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Terisi</span>
                            @else
                                <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">Perawatan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                            <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kamar ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
