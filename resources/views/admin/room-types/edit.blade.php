@extends('admin.layout')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit Room Type</h1>

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.room-types.update', $roomType) }}">
        @csrf
        @method('PUT')
        <div class="grid gap-4">
            <label class="block">
                <span class="text-gray-700">Type Name</span>
                <input type="text" name="type_name" value="{{ old('type_name', $roomType->type_name) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
            <label class="block">
                <span class="text-gray-700">Description</span>
                <textarea name="description" class="mt-1 block w-full border-gray-300 rounded">{{ old('description', $roomType->description) }}</textarea>
            </label>
            <label class="block">
                <span class="text-gray-700">Price per Night</span>
                <input type="number" step="0.01" name="price_per_night" value="{{ old('price_per_night', $roomType->price_per_night) }}" class="mt-1 block w-full border-gray-300 rounded" required>
            </label>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <a href="{{ route('admin.room-types.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
        </div>
    </form>
</div>
@endsection
