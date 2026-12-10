<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockBatch;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentBatch;
use App\Services\StockAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\FormDraft;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = StockAdjustment::with('product')
            ->latest()
            ->paginate(10);

        return view('stock-adjustment.index', compact('adjustments'));
    }


    public function report()
{
    $adjustments = StockAdjustment::with('product')
        ->latest()
        ->paginate(10);

    return view('stock-adjustment.report', compact('adjustments'));
}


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
                $availableStock = StockBatch::where('product_id', $product->id)
                    ->where('quantity_remaining', '>', 0)
                    ->where(function ($query) {
                        $query->whereNull('expiry_date')
                            ->orWhereDate('expiry_date', '>', today());
                    })
                    ->sum('quantity_remaining');

                return [
                    'id' => $product->id,
                    'barcode' => $product->barcode,
                    'product_name' => $product->product_name,
                    'unit' => $product->unitRelation->unit_name
                        ?? $product->unit
                        ?? '-',
                    'available_stock' => number_format((float) $availableStock, 3, '.', ''),
                ];
            }),
        ]);
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'adjustment_date' => 'required|date',
        'product_id' => 'required|array|min:1',
        'product_id.*' => 'required|exists:products,id',
        'barcode' => 'required|array|min:1',
        'barcode.*' => 'required|string',
        'adjustment_type' => 'required|in:increase,decrease',
        'quantity' => 'required|array|min:1',
        'quantity.*' => 'required|numeric|gt:0',
        'reason' => 'required|string|max:255',
    ]);

    // Make sure every product has a barcode and quantity.
    if (
        count($validated['product_id']) !== count($validated['barcode']) ||
        count($validated['product_id']) !== count($validated['quantity'])
    ) {
        throw ValidationException::withMessages([
            'products' => 'Product details are incomplete. Please check the selected products.',
        ]);
    }

    $savedProducts = DB::transaction(function () use ($validated) {

        $productsForAlerts = [];

        foreach ($validated['product_id'] as $index => $productId) {

            $product = Product::where('id', $productId)
                ->where('barcode', $validated['barcode'][$index])
                ->where('status', true)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'barcode' => 'A barcode does not match its selected product.',
                ]);
            }

            $quantity = round((float) $validated['quantity'][$index], 3);

            $adjustment = StockAdjustment::create([
                'adjustment_date' => $validated['adjustment_date'],
                'product_id' => $product->id,
                'adjustment_type' => $validated['adjustment_type'],
                'quantity' => $quantity,
                'reason' => $validated['reason'],
            ]);

            if ($validated['adjustment_type'] === 'increase') {

                // Create a separate batch for additional stock.
                $batch = StockBatch::create([
                    'stock_in_id' => null,
                    'product_id' => $product->id,
                    'supplier_id' => null,
                    'quantity_received' => $quantity,
                    'quantity_remaining' => $quantity,
                    'expiry_date' => null,
                ]);

                StockAdjustmentBatch::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'stock_batch_id' => $batch->id,
                    'quantity' => $quantity,
                ]);

            } else {

                // Get available, non-expired batches using FEFO.
                $batches = StockBatch::where('product_id', $product->id)
                    ->where('quantity_remaining', '>', 0)
                    ->where(function ($query) {
                        $query->whereNull('expiry_date')
                            ->orWhereDate('expiry_date', '>', today());
                    })
                    ->orderByRaw('expiry_date IS NULL ASC')
                    ->orderBy('expiry_date', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                $availableStock = (float) $batches->sum('quantity_remaining');

                if ($quantity > $availableStock) {
                    throw ValidationException::withMessages([
                        'quantity' =>
                            'Insufficient stock for ' . $product->product_name .
                            '. Available stock: ' . number_format($availableStock, 3),
                    ]);
                }

                $remainingToDeduct = $quantity;

                foreach ($batches as $batch) {

                    if ($remainingToDeduct <= 0) {
                        break;
                    }

                    $batchAvailable = (float) $batch->quantity_remaining;

                    $deductQuantity = min(
                        $remainingToDeduct,
                        $batchAvailable
                    );

                    $batch->quantity_remaining = round(
                        $batchAvailable - $deductQuantity,
                        3
                    );

                    $batch->save();

                    StockAdjustmentBatch::create([
                        'stock_adjustment_id' => $adjustment->id,
                        'stock_batch_id' => $batch->id,
                        'quantity' => $deductQuantity,
                    ]);

                    $remainingToDeduct = round(
                        $remainingToDeduct - $deductQuantity,
                        3
                    );
                }
            }

            $productsForAlerts[$product->id] = $product;
        }

        return array_values($productsForAlerts);
    });

    // Check minimum stock for every adjusted product.
    foreach ($savedProducts as $product) {
        StockAlertService::checkMinimumStock($product);
    }

    // Delete Stock Adjustment draft after successful submission.
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-adjustment-create')
    ->delete();

    return redirect()
        ->route('stock-adjustment.index')
        ->with('success', 'Stock Adjustment saved successfully!');
}
}
