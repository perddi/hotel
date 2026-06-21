@extends('layouts.admin')

@section('header', 'Manajemen Pemesanan')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium whitespace-nowrap">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Tamu</th>
                        <th class="px-6 py-4">Kamar</th>
                        <th class="px-6 py-4">Check-in / Out</th>
                        <th class="px-6 py-4">Total Harga</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50 transition whitespace-nowrap">
                            <td class="px-6 py-4 text-slate-500">#{{ $booking->id }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $booking->guest->name ?? 'Tamu Hapus' }}</td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-slate-800">{{ $booking->room->room_number ?? '-' }}</span><br>
                                <span class="text-xs text-slate-500">
                                    @if($booking->package_type === 'include_breakfast') Include Breakfast
                                    @elseif($booking->package_type === 'full_board') Full Board
                                    @else Room Only
                                    @endif
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} - 
                                {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $colors = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'confirmed' => 'bg-blue-100 text-blue-700',
                                        'checked_in' => 'bg-indigo-100 text-indigo-700',
                                        'checked_out' => 'bg-emerald-100 text-emerald-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                    ];
                                    $labels = [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'checked_in' => 'Checked In',
                                        'checked_out' => 'Checked Out',
                                        'cancelled' => 'Cancelled',
                                    ];
                                @endphp
                                <span class="{{ $colors[$booking->status] }} px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $labels[$booking->status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right flex items-center justify-end gap-3">
                                <a href="{{ route('admin.bookings.edit', $booking) }}" class="text-xs font-semibold text-brand-light hover:text-brand-dark uppercase tracking-wider">
                                    Edit
                                </a>
                                <!-- Status Update Form -->
                                <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" class="inline-flex">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="text-xs border border-slate-200 rounded py-1 px-2 text-slate-600 outline-none focus:ring-1 focus:ring-brand-light" onchange="this.form.submit()">
                                        <option disabled selected>Status...</option>
                                        <option value="pending">Pending</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="checked_in">Check In</option>
                                        <option value="checked_out">Check Out</option>
                                        <option value="cancelled">Cancel</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
