@extends('layouts.admin')

@section('header', 'Edit Kamar')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label for="room_number" class="block text-sm font-medium text-slate-700 mb-1">Nomor Kamar</label>
                <input type="text" name="room_number" id="room_number" value="{{ old('room_number', $room->room_number) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="floor" class="block text-sm font-medium text-slate-700 mb-1">Lantai Kamar</label>
                <input type="text" name="floor" id="floor" value="{{ old('floor', $room->floor) }}" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
            </div>

            <div>
                <label for="room_type_id" class="block text-sm font-medium text-slate-700 mb-1">Tipe Kamar</label>
                <select name="room_type_id" id="room_type_id" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" id="status" required class="w-full rounded-lg border-slate-300 border px-4 py-2 focus:ring-brand-light focus:border-brand-light">
                    <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                    <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Terisi (Occupied)</option>
                    <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Perawatan (Maintenance)</option>
                </select>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('admin.rooms.index') }}" class="px-5 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</a>
                <button type="submit" class="px-6 py-2 bg-brand-light text-white text-sm font-medium rounded-lg hover:bg-brand-dark transition-colors">Perbarui Kamar</button>
            </div>
        </form>
    </div>
@endsection
