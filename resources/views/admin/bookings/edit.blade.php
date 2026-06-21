@extends('layouts.admin')

@section('header')
    <span>Edit Pemesanan</span>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 max-w-3xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-xl font-bold text-slate-800">Edit Detail Pemesanan</h2>
        @if($booking->booking_code)
            <span class="font-mono bg-brand-light/10 text-brand-dark px-3 py-1 rounded text-sm font-bold">{{ $booking->booking_code }}</span>
        @endif
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tamu</label>
                <select name="guest_id" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
                    <option value="">Pilih Tamu</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id) == $guest->id ? 'selected' : '' }}>{{ $guest->name }} ({{ $guest->phone }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kamar</label>
                <select name="room_id" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
                    <option value="">Pilih Kamar</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                            Kamar {{ $room->room_number }} - {{ $room->roomType->name }} (Status: {{ $room->status }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Check-In</label>
                <input type="date" name="check_in" value="{{ old('check_in', $booking->check_in) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Check-Out</label>
                <input type="date" name="check_out" value="{{ old('check_out', $booking->check_out) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status Pemesanan</label>
                <select name="status" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
                    <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="checked_out" {{ old('status', $booking->status) == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                    <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Total Harga (Rp)</label>
                <input type="number" name="total_price" value="{{ old('total_price', $booking->total_price) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:ring-brand-light focus:border-brand-light" required>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.bookings.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-medium transition">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-brand-light hover:bg-brand-dark text-white rounded-lg text-sm font-medium transition">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
