@extends('admin.layout')

@section('title', 'Manage Categories')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">Manage Categories</h1>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700">
        + Add New Category
    </button>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-3 px-4">Name</th>
                <th class="text-left py-3 px-4">Slug</th>
                <th class="text-left py-3 px-4">Donuts Count</th>
                <th class="text-left py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 font-semibold">{{ $category->name }}</td>
                <td class="py-3 px-4 text-gray-600">{{ $category->slug }}</td>
                <td class="py-3 px-4">{{ $category->donuts_count }}</td>
                <td class="py-3 px-4">
                    <button onclick="editCategory({{ $category->id }}, '{{ $category->name }}')" class="text-blue-600 hover:text-blue-800 mr-3">Edit</button>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure? All donuts in this category will be uncategorized.')">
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

<!-- Add Category Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4">Add New Category</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Category Name</label>
                <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700">Create</button>
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4">Edit Category</h2>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Category Name</label>
                <input type="text" id="editName" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2">
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-pink-600 text-white px-6 py-3 rounded-lg hover:bg-pink-700">Update</button>
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(id, name) {
    document.getElementById('editForm').action = '/admin/categories/' + id;
    document.getElementById('editName').value = name;
    document.getElementById('editModal').classList.remove('hidden');
}
</script>
@endsection