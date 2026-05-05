@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Restaurant Menu</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.restaurant-menus.update', $restaurantMenu) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4">
            <label class="block">
                <span class="text-gray-700">Menu Name</span>
                <input type="text" name="menu_name" value="{{ old('menu_name', $restaurantMenu->menu_name) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Description</span>
                <textarea name="description" class="mt-1 block w-full border-gray-300 rounded">{{ old('description', $restaurantMenu->description) }}</textarea>
            </label>
            <label class="block">
                <span class="text-gray-700">Price</span>
                <input type="number" step="0.01" name="price" value="{{ old('price', $restaurantMenu->price) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Image URL</span>
                <input type="text" name="image" value="{{ old('image', $restaurantMenu->image) }}" class="mt-1 block w-full border-gray-300 rounded">
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.restaurant-menus.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
