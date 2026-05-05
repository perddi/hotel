@extends('layouts.admin')

@section('header')
    <div class="flex justify-between items-center w-full">
        <span>Manajemen Tamu</span>
        <a href="{{ route('admin.guests.create') }}" class="bg-brand-light hover:bg-brand-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            + Tambah Tamu
        </a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium whitespace-nowrap">
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">No. HP</th>
                        <th class="px-6 py-4">No. Identitas</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($guests as $guest)
                        <tr class="hover:bg-slate-50 transition whitespace-nowrap">
                            <td class="px-6 py-4 text-slate-800 font-semibold">{{ $guest->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $guest->email }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $guest->phone ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $guest->identity_number ?? '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="text-indigo-600 hover:text-indigo-900 font-medium mr-3">Edit</a>
                                <form action="{{ route('admin.guests.destroy', $guest) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data tamu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data tamu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
