@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Restaurant Order Details</h1>
        <a href="{{ route('admin.restaurant-order-details.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Detail</a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($details as $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $detail->restaurantOrder?->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $detail->restaurantMenu?->menu_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $detail->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="{{ route('admin.restaurant-order-details.edit', $detail) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            <form action="{{ route('admin.restaurant-order-details.destroy', $detail) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this order detail?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $details->links() }}</div>
</div>
@endsection
