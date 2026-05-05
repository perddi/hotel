@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Payment</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            <label class="block">
                <span class="text-gray-700">Booking</span>
                <select name="booking_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select booking</option>
                    @foreach($bookings as $booking)
                        <option value="{{ $booking->id }}" {{ old('booking_id', $payment->booking_id) == $booking->id ? 'selected' : '' }}>{{ $booking->guest?->full_name }} - {{ $booking->room?->room_number }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Payment Method</span>
                <input type="text" name="payment_method" value="{{ old('payment_method', $payment->payment_method) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Amount</span>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Status</span>
                <select name="status" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ old('status', $payment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="failed" {{ old('status', $payment->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </label>
            <label class="block md:col-span-2">
                <span class="text-gray-700">Payment Date</span>
                <input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.payments.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
