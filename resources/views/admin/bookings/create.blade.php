@extends('layouts.admin')

@section('header', 'Buat Pemesanan Offline')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-serif font-bold text-slate-800">Pemesanan Manual</h2>
            <p class="text-slate-500 text-sm mt-1">Buat pesanan untuk tamu yang datang langsung ke hotel.</p>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-lg hover:bg-slate-50 transition-colors flex items-center gap-2 text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <form action="{{ route('admin.bookings.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Guest Selection -->
                <div class="col-span-1 md:col-span-2">
                    <label for="guest_id" class="block text-sm font-medium text-slate-700 mb-2">Pilih Tamu</label>
                    <div class="flex gap-4">
                        <select name="guest_id" id="guest_id" required class="flex-1 rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                            <option value="">-- Pilih Tamu yang sudah terdaftar --</option>
                            @foreach($guests as $guest)
                                <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                                    {{ $guest->name ?? $guest->full_name ?? 'Guest' }} ({{ $guest->email }})
                                </option>
                            @endforeach
                        </select>
                        <a href="{{ route('admin.guests.create') }}" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition flex items-center whitespace-nowrap">
                            + Tamu Baru
                        </a>
                    </div>
                    @error('guest_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Room Selection -->
                <div class="col-span-1 md:col-span-2">
                    <label for="room_id" class="block text-sm font-medium text-slate-700 mb-2">Pilih Kamar Tersedia</label>
                    <select name="room_id" id="room_id" required class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                        <option value="">-- Pilih Kamar --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                Lantai {{ $room->floor ?? '-' }} - Nomor {{ $room->number ?? $room->room_number ?? '-' }} ({{ $room->roomType->name ?? 'Tipe' }} - Rp {{ number_format($room->roomType->price ?? 0, 0, ',', '.') }}/malam)
                            </option>
                        @endforeach
                    </select>
                    @error('room_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Check In & Check Out -->
                <div>
                    <label for="check_in" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Check-In</label>
                    <input type="date" name="check_in" id="check_in" required value="{{ old('check_in', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                    @error('check_in') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="check_out" class="block text-sm font-medium text-slate-700 mb-2">Tanggal Check-Out</label>
                    <input type="date" name="check_out" id="check_out" required value="{{ old('check_out', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                    @error('check_out') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 mt-8 flex items-center justify-between">
                <div class="text-sm text-slate-500 max-w-md">
                    <span class="font-medium text-slate-800">Catatan:</span> Pemesanan manual akan otomatis berstatus <strong>Confirmed</strong> dan memotong ketersediaan kamar. Pembayaran dianggap telah dilakukan secara tunai (Cash).
                </div>
                <button type="submit" class="px-8 py-3 bg-brand-light text-white font-medium rounded-lg hover:bg-brand-dark transition-colors shadow-md shadow-brand-light/20 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Pemesanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
