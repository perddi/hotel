@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Order Detail</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.restaurant-order-details.update', $restaurantOrderDetail) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4">
            <label class="block">
                <span class="text-gray-700">Restaurant Order</span>
                <select name="restaurant_order_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select order</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ old('restaurant_order_id', $restaurantOrderDetail->restaurant_order_id) == $order->id ? 'selected' : '' }}>Order #{{ $order->id }} - {{ $order->guest?->full_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Menu</span>
                <select name="restaurant_menu_id" class="mt-1 block w-full border-gray-300 rounded" required>
                    <option value="">Select menu</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}" {{ old('restaurant_menu_id', $restaurantOrderDetail->restaurant_menu_id) == $menu->id ? 'selected' : '' }}>{{ $menu->menu_name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-gray-700">Quantity</span>
                <input type="number" name="quantity" value="{{ old('quantity', $restaurantOrderDetail->quantity) }}" class="mt-1 block w-full border-gray-300 rounded" min="1" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Subtotal</span>
                <input type="number" step="0.01" name="subtotal" value="{{ old('subtotal', $restaurantOrderDetail->subtotal) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.restaurant-order-details.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
