@extends('admin.layout')

@section('title', 'Manage Donuts')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">Manage Donuts</h1>
    <a href="{{ route('admin.donuts.create') }}" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700">
        + Add New Donut
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-3 px-4">Image</th>
                <th class="text-left py-3 px-4">Name</th>
                <th class="text-left py-3 px-4">Category</th>
                <th class="text-left py-3 px-4">Price</th>
                <th class="text-left py-3 px-4">Stock</th>
                <th class="text-left py-3 px-4">Available</th>
                <th class="text-left py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donuts as $donut)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4">
                    <img src="{{ $donut->image }}" alt="{{ $donut->name }}" class="w-16 h-16 object-cover rounded">
                </td>
                <td class="py-3 px-4 font-semibold">{{ $donut->name }}</td>
                <td class="py-3 px-4">{{ $donut->category ? $donut->category->name : 'No category' }}</td>
                <td class="py-3 px-4">${{ number_format($donut->price, 2) }}</td>
                <td class="py-3 px-4">{{ $donut->stock }}</td>
                <td class="py-3 px-4">
                    @if($donut->is_available)
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Yes</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-sm">No</span>
                    @endif
                </td>
                <td class="py-3 px-4">
                    <a href="{{ route('admin.donuts.edit', $donut->id) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                    <form action="{{ route('admin.donuts.destroy', $donut->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this donut?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection