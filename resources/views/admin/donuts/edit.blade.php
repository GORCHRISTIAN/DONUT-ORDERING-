@extends('admin.layout')

@section('title', 'Edit Donut')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold mb-8">Edit Donut</h1>

    <form action="{{ route('admin.donuts.update', $donut->id) }}" method="POST" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Name</label>
            <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2" value="{{ old('name', $donut->name) }}">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Description</label>
            <textarea name="description" required rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2">{{ old('description', $donut->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Category</label>
            <select name="category_id" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                <option value="">No category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $donut->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Price ($)</label>
                <input type="number" step="0.01" name="price" required class="w-full border border-gray-300 rounded-lg px-4 py-2" value="{{ old('price', $donut->price) }}">
                @error('price')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Stock</label>
                <input type="number" name="stock" required class="w-full border border-gray-300 rounded-lg px-4 py-2" value="{{ old('stock', $donut->stock) }}">
                @error('stock')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Image URL</label>
            <input type="url" name="image" required placeholder="https://example.com/image.jpg" class="w-full border border-gray-300 rounded-lg px-4 py-2" value="{{ old('image', $donut->image) }}">
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            @if($donut->image)
                <img src="{{ $donut->image }}" alt="Preview" class="mt-2 w-32 h-32 object-cover rounded">
            @endif
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_available" value="1" {{ old('is_available', $donut->is_available) ? 'checked' : '' }} class="mr-2">
                <span class="text-gray-700 font-bold">Available for sale</span>
            </label>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700">
                Update Donut
            </button>
            <a href="{{ route('admin.donuts.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection