<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::withCount('products')
            ->when($search, function ($query) use ($search) {
                $query->where('category_name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
    'category_name' => 'required|string|max:255|unique:categories,category_name',
    'category_code' => 'required|string|max:50|unique:categories,category_code',
]);

        Category::create([
    'category_name' => $request->category_name,
    'category_code' => $request->category_code,
]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category added successfully!');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
    'category_name' => 'required|string|max:255|unique:categories,category_name,' . $category->id,
    'category_code' => 'required|string|max:50|unique:categories,category_code,' . $category->id,
]);

       $category->update([
    'category_name' => $request->category_name,
    'category_code' => $request->category_code,
]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'This category is assigned to products. Change those products to another category before deleting it.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully!');
    }


    public function quickStore(Request $request)
{
    $validated = $request->validate([
        'category_name' => 'required|string|max:255|unique:categories,category_name',
        'category_code' => 'required|string|max:50|unique:categories,category_code',
    ]);

    $category = Category::create($validated);

    return response()->json([
        'success' => true,
        'id' => $category->id,
        'name' => $category->category_name,
        'message' => 'Category added successfully!'
    ]);
}
}