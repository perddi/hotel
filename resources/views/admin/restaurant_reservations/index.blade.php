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
                                {{ \Carbon\Carbon::parse($reservation->reservation_time)->format('H:i') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700 whitespace-nowrap">{{ $reservation->guests_count }}</td>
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
                                <form action="{{ route('admin.restaurant-reservations.update', $reservation) }}" method="POST" class="inline-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="text-sm border-slate-300 rounded-md py-1 px-2 text-slate-600 outline-none focus:ring-1 focus:ring-brand-light" onchange="this.form.submit()">
                                        <option disabled selected>Ubah Status...</option>
                                        <option value="pending">Pending</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada reservasi restoran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
