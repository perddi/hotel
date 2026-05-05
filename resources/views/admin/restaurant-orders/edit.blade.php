@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Restaurant Order</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.restaurant-orders.update', $restaurantOrder) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4">
            <label class="block">
                <span class="text-gray-700">Guest</span>
                <select name="guest_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select guest</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" {{ old('guest_id', $restaurantOrder->guest_id) == $guest->id ? 'selected' : '' }}>{{ $guest->full_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Order Date</span>
                <input type="date" name="order_date" value="{{ old('order_date', $restaurantOrder->order_date) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Total Amount</span>
                <input type="number" step="0.01" name="total_amount" value="{{ old('total_amount', $restaurantOrder->total_amount) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Status</span>
                <select name="status" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="pending" {{ old('status', $restaurantOrder->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ old('status', $restaurantOrder->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="cancelled" {{ old('status', $restaurantOrder->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.restaurant-orders.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
