@extends('layouts.admin')

@section('header', 'Pesanan Restoran')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-sm font-medium whitespace-nowrap">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Tamu</th>
                        <th class="px-6 py-4">Detail Menu</th>
                        <th class="px-6 py-4">Total Harga</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 text-slate-500 whitespace-nowrap">#{{ $order->id }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800 whitespace-nowrap">{{ $order->guest->name ?? 'Unknown' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                <ul class="list-disc pl-4">
                                    @foreach($order->orderDetails as $detail)
                                        <li>{{ $detail->menu->name ?? 'Menu Dihapus' }} (x{{ $detail->quantity }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700 whitespace-nowrap">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($order->status === 'ordered')
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">Ordered</span>
                                @else
                                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">Paid</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.restaurant-orders.update', $order) }}" method="POST" class="inline-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="text-sm border-slate-300 rounded-md py-1 px-2 text-slate-600 outline-none focus:ring-1 focus:ring-brand-light" onchange="this.form.submit()">
                                        <option disabled selected>Ubah Status...</option>
                                        <option value="ordered">Ordered</option>
                                        <option value="paid">Paid</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada pesanan restoran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
