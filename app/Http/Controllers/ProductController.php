<?php

namespace App\Http\Controllers;
use App\Traits\LogsActivity;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use App\Models\StockBatch;
use Illuminate\Http\Request;

class ProductController extends Controller
{
        use LogsActivity;
    // Display all products
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::with(['categoryRelation', 'unitRelation'])
            ->withSum([
    'stockBatches as available_stock' => function ($query) {
        $query->where('quantity_remaining', '>', 0)
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                  ->orWhereDate('expiry_date', '>=', today());
            });
    }
], 'quantity_remaining')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('product_name', 'like', '%' . $search . '%')
                      ->orWhere('barcode', 'like', '%' . $search . '%')
                      ->orWhere('category', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('items.index', compact('products', 'search'));
    }



    // Show product batch and expiry details
public function details(Product $item)
{
    $batches = StockBatch::with(['stockIn', 'supplier'])
        ->where('product_id', $item->id)
        ->latest()
        ->get();

    return view('items.details', compact('item', 'batches'));
}

    // Show Add Product form
    public function create()
    {
        $categories = Category::where('status', true)
            ->orderBy('category_name')
            ->get();

        $units = Unit::where('status', true)
            ->orderBy('unit_name')
            ->get();

        return view('items.create', compact('categories', 'units'));
    }

    // Save new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barcode' => 'required|string|max:255|unique:products,barcode',
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'minimum_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $category = Category::findOrFail($validated['category_id']);
        $unit = Unit::findOrFail($validated['unit_id']);

       $product = Product::create([
    'barcode' => $validated['barcode'],
    'product_name' => $validated['product_name'],

    // Keep existing columns synchronized
    'category' => $category->category_name,
    'category_id' => $category->id,

    'unit' => $unit->unit_name,
    'unit_id' => $unit->id,

    'minimum_stock' => $validated['minimum_stock'],
    'description' => $validated['description'] ?? null,
]);

$this->logActivity(
    'Created',
    'Products',
    'Added a new product: ' . $product->product_name,
    null,
    $product->only([
        'barcode',
        'product_name',
        'category_id',
        'unit_id',
        'minimum_stock',
        'description'
    ])
);

        return redirect()
            ->route('items.index')
            ->with('success', 'Product added successfully!');
    }

    // Show Edit Product form
    public function edit(Product $item)
    {
        $categories = Category::where('status', true)
            ->orderBy('category_name')
            ->get();

        $units = Unit::where('status', true)
            ->orderBy('unit_name')
            ->get();

        return view('items.edit', [
            'product' => $item,
            'categories' => $categories,
            'units' => $units,
        ]);
    }

    
   // Update product
public function update(Request $request, Product $item)
{
    $validated = $request->validate([
        'barcode' => 'required|string|max:255|unique:products,barcode,' . $item->id,
        'product_name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'unit_id' => 'required|exists:units,id',
        'minimum_stock' => 'required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    // Capture old values before updating
    $oldValues = $item->only([
        'barcode',
        'product_name',
        'category_id',
        'unit_id',
        'minimum_stock',
        'description'
    ]);

    $category = Category::findOrFail($validated['category_id']);
    $unit = Unit::findOrFail($validated['unit_id']);

    $item->update([
        'barcode' => $validated['barcode'],
        'product_name' => $validated['product_name'],

        // Keep existing columns synchronized
        'category' => $category->category_name,
        'category_id' => $category->id,

        'unit' => $unit->unit_name,
        'unit_id' => $unit->id,

        'minimum_stock' => $validated['minimum_stock'],
        'description' => $validated['description'] ?? null,
    ]);

    // Record the update in audit logs
    $this->logActivity(
        'Updated',
        'Products',
        'Updated product: ' . $item->product_name,
        $oldValues,
        $item->fresh()->only([
            'barcode',
            'product_name',
            'category_id',
            'unit_id',
            'minimum_stock',
            'description'
        ])
    );

    return redirect()
        ->route('items.index')
        ->with('success', 'Product updated successfully!');
}
    // Delete product
    // Delete product
public function destroy(Product $item)
{
    // Capture product details before deletion
    $oldValues = $item->only([
        'barcode',
        'product_name',
        'category_id',
        'unit_id',
        'minimum_stock',
        'description'
    ]);

    $this->logActivity(
        'Deleted',
        'Products',
        'Deleted product: ' . $item->product_name,
        $oldValues,
        null
    );

    $item->delete();

    return redirect()
        ->route('items.index')
        ->with('success', 'Product deleted successfully!');
}

    // Display deleted products
public function deleted()
{
    $products = Product::onlyTrashed()
        ->with(['categoryRelation', 'unitRelation'])
        ->latest('deleted_at')
        ->paginate(10);

    return view('items.deleted', compact('products'));
}


// Restore deleted product
// Restore deleted product
public function restore($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);

    $product->restore();

    $this->logActivity(
        'Restored',
        'Products',
        'Restored product: ' . $product->product_name,
        null,
        $product->only([
            'barcode',
            'product_name',
            'category_id',
            'unit_id',
            'minimum_stock',
            'description'
        ])
    );

    return redirect()
        ->route('items.deleted')
        ->with('success', 'Product restored successfully!');
}



// Save a new product from the Stock In popup
public function storeFromStockIn(Request $request)
{
    $validated = $request->validate([
        'barcode' => 'required|string|max:255|unique:products,barcode',
        'product_name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'unit_id' => 'required|exists:units,id',
        'minimum_stock' => 'required|integer|min:0',
        'description' => 'nullable|string',
    ]);

    $category = Category::findOrFail($validated['category_id']);
    $unit = Unit::findOrFail($validated['unit_id']);

    $product = Product::create([
        'barcode' => $validated['barcode'],
        'product_name' => $validated['product_name'],
        'category' => $category->category_name,
        'category_id' => $category->id,
        'unit' => $unit->unit_name,
        'unit_id' => $unit->id,
        'minimum_stock' => $validated['minimum_stock'],
        'description' => $validated['description'] ?? null,
    ]);

    $this->logActivity(
    'Created',
    'Products',
    'Added a new product through Stock In: ' . $product->product_name,
    null,
    $product->only([
        'barcode',
        'product_name',
        'category_id',
        'unit_id',
        'minimum_stock',
        'description'
    ])
);

    return response()->json([
        'success' => true,
        'message' => 'Product added successfully!',
        'product' => [
            'id' => $product->id,
            'barcode' => $product->barcode,
            'product_name' => $product->product_name,
            'category' => $category->category_name,
            'unit' => $unit->unit_name,
            'available_stock' => 0,
        ],
    ]);
}
}
