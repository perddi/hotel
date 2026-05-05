@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Booking</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <label class="block">
                <span class="text-gray-700">Guest</span>
                <select name="guest_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select guest</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id) == $guest->id ? 'selected' : '' }}>{{ $guest->full_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Room</span>
                <select name="room_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>{{ $room->room_number }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Check-In Date</span>
                <input type="date" name="check_in_date" value="{{ old('check_in_date', $booking->check_in_date) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Check-Out Date</span>
                <input type="date" name="check_out_date" value="{{ old('check_out_date', $booking->check_out_date) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Status</span>
                <select name="status" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </label>
            <label class="block md:col-span-2">
                <span class="text-gray-700">Total Amount</span>
                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $booking->total_amount) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
