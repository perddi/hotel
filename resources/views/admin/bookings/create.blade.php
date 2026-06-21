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

                <div class="col-span-1 md:col-span-2 grid grid-cols-2 gap-6">
                    <div>
                        <label for="check_in_time" class="block text-sm font-medium text-slate-700 mb-2">Jam Check-In (Estimasi)</label>
                        <input type="time" name="check_in_time" id="check_in_time" required value="{{ old('check_in_time', '14:00') }}" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                        @error('check_in_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="check_out_time" class="block text-sm font-medium text-slate-700 mb-2">Jam Check-Out (Otomatis)</label>
                        <input type="time" name="check_out_time" id="check_out_time" value="{{ old('check_out_time', '12:00') }}" readonly class="w-full rounded-lg border-slate-300 shadow-sm bg-slate-50 focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                        @error('check_out_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2 grid grid-cols-3 gap-6">
                    <div>
                        <label for="extra_beds" class="block text-sm font-medium text-slate-700 mb-2">Extra Bed (Maks 1)</label>
                        <select name="extra_beds" id="extra_beds" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                            <option value="0" {{ old('extra_beds') == 0 ? 'selected' : '' }}>0</option>
                            <option value="1" {{ old('extra_beds') == 1 ? 'selected' : '' }}>1</option>
                        </select>
                        @error('extra_beds') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="extra_pillows" class="block text-sm font-medium text-slate-700 mb-2">Bantal (Maks 2)</label>
                        <select name="extra_pillows" id="extra_pillows" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                            <option value="0" {{ old('extra_pillows') == 0 ? 'selected' : '' }}>0</option>
                            <option value="1" {{ old('extra_pillows') == 1 ? 'selected' : '' }}>1</option>
                            <option value="2" {{ old('extra_pillows') == 2 ? 'selected' : '' }}>2</option>
                        </select>
                        @error('extra_pillows') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="extra_bolsters" class="block text-sm font-medium text-slate-700 mb-2">Guling (Maks 2)</label>
                        <select name="extra_bolsters" id="extra_bolsters" class="w-full rounded-lg border-slate-300 shadow-sm focus:border-brand-light focus:ring-brand-light px-4 py-2 border">
                            <option value="0" {{ old('extra_bolsters') == 0 ? 'selected' : '' }}>0</option>
                            <option value="1" {{ old('extra_bolsters') == 1 ? 'selected' : '' }}>1</option>
                            <option value="2" {{ old('extra_bolsters') == 2 ? 'selected' : '' }}>2</option>
                        </select>
                        @error('extra_bolsters') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkInInput = document.getElementById('check_in');
        const checkOutInput = document.getElementById('check_out');

        checkInInput.addEventListener('change', function() {
            if (this.value) {
                const checkInDate = new Date(this.value);
                // Add 1 day
                checkInDate.setDate(checkInDate.getDate() + 1);
                
                // Format to YYYY-MM-DD
                const yyyy = checkInDate.getFullYear();
                let mm = checkInDate.getMonth() + 1;
                let dd = checkInDate.getDate();
                if (mm < 10) mm = '0' + mm;
                if (dd < 10) dd = '0' + dd;
                
                const minCheckOutStr = `${yyyy}-${mm}-${dd}`;
                checkOutInput.min = minCheckOutStr;
                
                // Set value if empty or older than check-in
                if (!checkOutInput.value || checkOutInput.value <= this.value) {
                    checkOutInput.value = minCheckOutStr;
                }
            }
        });
    });
</script>
@endsection
