@extends('layouts.admin')

@section('header', 'Manajemen Pembayaran')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium whitespace-nowrap">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Tipe / Referensi</th>
                        <th class="px-6 py-4">Jumlah (Rp)</th>
                        <th class="px-6 py-4">Metode</th>
                        <th class="px-6 py-4">Catatan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-slate-50 transition whitespace-nowrap">
                            <td class="px-6 py-4 text-slate-500">#{{ $payment->id }}</td>
                            <td class="px-6 py-4 text-slate-800">
                                @if($payment->booking_id)
                                    <span class="bg-slate-100 px-2 py-1 rounded text-xs">Booking #{{ $payment->booking_id }}</span>
                                @elseif($payment->restaurant_order_id)
                                    <span class="bg-slate-100 px-2 py-1 rounded text-xs">Resto #{{ $payment->restaurant_order_id }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">{{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-600 capitalize">{{ str_replace('_', ' ', $payment->payment_method) }}</td>
                            <td class="px-6 py-4 text-slate-500 text-sm">{{ $payment->note ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @php
                                    $colors = [
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'paid' => 'bg-emerald-100 text-emerald-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp
                                <span class="{{ $colors[$payment->payment_status] }} px-3 py-1 rounded-full text-xs font-semibold capitalize">
                                    {{ $payment->payment_status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form action="{{ route('admin.payments.update', $payment) }}" method="POST" class="inline-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="payment_status" class="text-sm border-slate-300 rounded-md py-1 px-2 text-slate-600 outline-none focus:ring-1 focus:ring-brand-light" onchange="this.form.submit()">
                                        <option disabled selected>Ubah Status...</option>
                                        <option value="pending">Pending</option>
                                        <option value="paid">Paid</option>
                                        <option value="failed">Failed</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
