<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donut;
use App\Models\Category;
use Illuminate\Http\Request;

class DonutManagementController extends Controller
{
    public function index()
    {
        $donuts = Donut::with('category')->get();
        return view('admin.donuts.index', compact('donuts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.donuts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'required|url',
            'is_available' => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');

        Donut::create($validated);

        return redirect()->route('admin.donuts.index')->with('success', 'Donut created successfully!');
    }

    public function edit($id)
    {
        $donut = Donut::findOrFail($id);
        $categories = Category::all();
        return view('admin.donuts.edit', compact('donut', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $donut = Donut::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'required|url',
            'is_available' => 'boolean',
        ]);

        $validated['is_available'] = $request->has('is_available');

        $donut->update($validated);

        return redirect()->route('admin.donuts.index')->with('success', 'Donut updated successfully!');
    }

    public function destroy($id)
    {
        $donut = Donut::findOrFail($id);
        $donut->delete();

        return redirect()->route('admin.donuts.index')->with('success', 'Donut deleted successfully!');
    }
}