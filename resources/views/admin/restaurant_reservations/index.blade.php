@extends('layouts.admin')

@section('header', 'Reservasi Restoran')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium whitespace-nowrap">
                        <th class="px-6 py-4">Kode / ID</th>
                        <th class="px-6 py-4">Informasi Tamu</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Jml Orang</th>
                        <th class="px-6 py-4">Meja</th>
                        <th class="px-6 py-4">Catatan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reservations as $reservation)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">
                                <span class="font-mono text-brand-dark font-semibold">{{ $reservation->reservation_code }}</span><br>
                                <span class="text-xs">#{{ $reservation->id }}</span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800 whitespace-nowrap">
                                {{ $reservation->name }}<br>
                                <span class="text-xs text-slate-500 font-normal">{{ $reservation->phone }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}<br>
                                {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($reservation->reservation_time)->addHours(3)->format('H:i') }} <span class="text-[10px] text-slate-400 font-bold block">(Durasi 3 Jam)</span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700 whitespace-nowrap">{{ $reservation->guests_count }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($reservation->table_number)
                                    <span class="font-mono bg-brand-light/10 text-brand-dark px-2.5 py-0.5 rounded text-xs font-bold">Meja {{ $reservation->table_number }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum dialokasi</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $reservation->note ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($reservation->status === 'pending')
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">Pending</span>
                                @elseif($reservation->status === 'confirmed')
                                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">Confirmed</span>
                                @elseif($reservation->status === 'completed')
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Completed</span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Cancelled</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.restaurant-reservations.update', $reservation) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="table_number" value="{{ old('table_number', $reservation->table_number) }}" placeholder="No. Meja" class="w-20 text-xs border border-slate-300 rounded py-1.5 px-2 text-slate-700 outline-none focus:ring-1 focus:ring-brand-light">
                                    <select name="status" class="text-xs border border-slate-300 rounded py-1.5 px-2 text-slate-700 outline-none focus:ring-1 focus:ring-brand-light">
                                        <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="bg-brand-light hover:bg-brand-dark text-white text-xs px-3 py-1.5 rounded font-semibold transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-500">Belum ada reservasi restoran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
