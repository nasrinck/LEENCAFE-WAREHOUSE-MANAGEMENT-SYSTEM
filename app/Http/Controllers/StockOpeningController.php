<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockBatch;
use App\Models\StockOpening;
use App\Services\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FormDraft;

class StockOpeningController extends Controller
{
    // Display Stock Opening page
    public function index()
    {
        $stockOpenings = StockOpening::with('product')
            ->latest()
            ->paginate(10);

        return view('stock-opening.index', compact('stockOpenings'));
    }

    // Search products using barcode or product name
    public function lookupProduct(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $search = trim($request->search);

        $products = Product::with(['categoryRelation', 'unitRelation'])
            ->where('status', true)
            ->where(function ($query) use ($search) {
                $query->where('barcode', $search)
                    ->orWhere('product_name', 'LIKE', '%' . $search . '%');
            })
            ->orderByRaw(
                'CASE WHEN barcode = ? THEN 0 ELSE 1 END',
                [$search]
            )
            ->limit(10)
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found. Please register it in Items first.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'products' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'barcode' => $product->barcode,
                    'product_name' => $product->product_name,
                    'unit' => $product->unitRelation->unit_name
                        ?? $product->unit
                        ?? '-',
                ];
            }),
        ]);
    }

    // Save Opening Stock
    public function store(Request $request)
    {
        $validated = $request->validate([
            'opening_date' => 'required|date',

            'products' => 'required|array|min:1',

            'products.*.product_id' => 'required|exists:products,id',

            'products.*.barcode' => 'required|string',

            'products.*.quantity' => 'required|numeric|gt:0',
        ]);

        $productsToSave = [];

        foreach ($validated['products'] as $index => $item) {

            $product = Product::where('id', $item['product_id'])
                ->where('barcode', $item['barcode'])
                ->where('status', true)
                ->first();

            if (!$product) {
                return back()
                    ->withInput()
                    ->withErrors([
                        "products.$index.product_id" =>
                            'Barcode does not match the selected product.',
                    ]);
            }

            $productsToSave[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
            ];
        }

        $savedProducts = [];

        DB::transaction(function () use (
            $validated,
            $productsToSave,
            &$savedProducts
        ) {
            foreach ($productsToSave as $item) {

                $product = Product::where('id', $item['product']->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = round((float) $item['quantity'], 3);

                // Create a batch for Opening Stock
                $batch = StockBatch::create([
                    'stock_in_id' => null,
                    'product_id' => $product->id,
                    'supplier_id' => null,
                    'quantity_received' => $quantity,
                    'quantity_remaining' => $quantity,
                    'expiry_date' => null,
                ]);

                // Save Opening Stock history
                StockOpening::create([
                    'opening_date' => $validated['opening_date'],
                    'product_id' => $product->id,
                    'stock_batch_id' => $batch->id,
                    'opening_quantity' => $quantity,
                ]);

                $savedProducts[$product->id] = $product;
            }
        });

        // Check minimum stock alerts
        foreach ($savedProducts as $product) {
            StockAlertService::checkMinimumStock($product);
        }


        // Delete Stock Opening draft after successful submission.
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-opening-create')
    ->delete();

        return redirect()
            ->route('stock-opening.index')
            ->with('success', 'Opening Stock saved successfully!');
    }
}