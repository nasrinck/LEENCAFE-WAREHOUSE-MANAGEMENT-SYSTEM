<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockBatch;
use App\Models\StockOut;
use App\Models\StockOutBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\StockAlertService;
use App\Traits\LogsActivity;
use App\Models\FormDraft;

class StockOutController extends Controller
{
     use LogsActivity;
    // Display Stock Out page
   public function index(Request $request)
{
    $search = $request->input('search');

    $stockOuts = StockOut::query()
        ->selectRaw('
            reference_no,
            MIN(created_at) as stock_date,
            COUNT(DISTINCT product_id) as total_products
        ')
        ->when($search, function ($query) use ($search) {
            $query->where('reference_no', 'LIKE', '%' . $search . '%');
        })
        ->groupBy('reference_no')
        ->orderByDesc('stock_date')
        ->paginate(10)
        ->withQueryString();

    return view('stock-out.index', compact('stockOuts', 'search'));
}


public function create()
{
    return view('stock-out.form');
}


public function edit($referenceNo)
{
    $stockOuts = StockOut::with([
        'product.categoryRelation',
        'product.unitRelation',
        'batches'
    ])
    ->where('reference_no', $referenceNo)
    ->get();

    if ($stockOuts->isEmpty()) {
        return redirect()
            ->route('stock-out.index')
            ->with('error', 'Stock Out transaction not found.');
    }

    $products = $stockOuts->map(function ($stockOut) {

        $product = $stockOut->product;

        if (!$product) {
            return null;
        }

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
            'category' => $product->categoryRelation->category_name
                ?? $product->category
                ?? '-',
            'unit' => $product->unitRelation->unit_name
                ?? $product->unit
                ?? '-',
            'available_stock' => (float) $availableStock
                + (float) $stockOut->quantity,
            'quantity' => (float) $stockOut->quantity,
        ];
    })->filter()->values();

    return view('stock-out.form', [
        'editing' => true,
        'referenceNo' => $referenceNo,
        'products' => $products,
    ]);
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
            ->orderByRaw('CASE WHEN barcode = ? THEN 0 ELSE 1 END', [$search])
            ->limit(10)
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        $result = $products->map(function ($product) {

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

                'category' => $product->categoryRelation->category_name
                    ?? $product->category
                    ?? '-',

                'unit' => $product->unitRelation->unit_name
                    ?? $product->unit
                    ?? '-',

                'available_stock' => (float) $availableStock,
            ];
        });

        return response()->json([
            'success' => true,
            'products' => $result,
        ]);
    }


    // Save multiple Stock Out transactions
    public function store(Request $request)
    {
        $validated = $request->validate([
            'products' => 'required|array|min:1',

            'products.*.product_id' => 'required|exists:products,id|distinct',

            'products.*.barcode' => 'required|string',

            'products.*.quantity' => 'required|numeric|gt:0',
        ]);

        $savedProducts = [];
        $auditProducts = [];
        $referenceNo = 'SO-' . now()->format('YmdHis') . '-' . random_int(100, 999);

        DB::transaction(function () use ($validated, &$savedProducts, $referenceNo) {

            foreach ($validated['products'] as $index => $item) {

                // Lock and verify product
                $product = Product::where('id', $item['product_id'])
                    ->where('barcode', $item['barcode'])
                    ->where('status', true)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        "products.$index.product_id" =>
                            'The barcode does not match the selected product.',
                    ]);
                }


                // Get available, non-expired batches.
                // FEFO: Earliest expiry date first.
                // Batches without expiry dates are considered last.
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

                $requestedQuantity = (float) $item['quantity'];


                // Validate available stock
                if ($requestedQuantity > $availableStock) {

                    throw ValidationException::withMessages([
                        "products.$index.quantity" =>
                            'Insufficient stock for '
                            . $product->product_name
                            . '. Available stock: '
                            . number_format($availableStock, 3),
                    ]);
                }


                // Create Stock Out record
               $stockOut = StockOut::create([
    'reference_no' => $referenceNo,
    'product_id' => $product->id,
    'quantity' => $requestedQuantity,
]);


                $remainingToDeduct = $requestedQuantity;


                // Deduct stock using FEFO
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


                    // Record batch deduction
                    StockOutBatch::create([
                        'stock_out_id' => $stockOut->id,
                        'stock_batch_id' => $batch->id,
                        'quantity' => $deductQuantity,
                    ]);


                    $remainingToDeduct = round(
                        $remainingToDeduct - $deductQuantity,
                        3
                    );
                }


                $savedProducts[] = $product;

                $auditProducts[] = [
    'product_id' => $product->id,
    'product_name' => $product->product_name,
    'barcode' => $product->barcode,
    'quantity' => $requestedQuantity,
];
            }
        });
           



        $this->logActivity(
    'Created',
    'Stock Out',
    'Issued stock under reference: ' . $referenceNo,
    null,
    [
        'reference_no' => $referenceNo,
        'products' => $auditProducts,
    ]
);

        // Check minimum stock alerts after saving
        foreach ($savedProducts as $product) {
            StockAlertService::checkMinimumStock($product);
        }

        // Delete Stock Out draft after successful submission
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-out-create')
    ->delete();


        return redirect()
            ->route('stock-out.index')
            ->with('success', 'Stock issued successfully!');
    }




    public function update(Request $request, $referenceNo)
{
    $validated = $request->validate([
        'products' => 'required|array|min:1',
        'products.*.product_id' => 'required|exists:products,id|distinct',
        'products.*.barcode' => 'required|string',
        'products.*.quantity' => 'required|numeric|gt:0',
    ]);

    $savedProducts = [];


    $auditProducts = [];


    $oldStockOuts = StockOut::with('product')
    ->where('reference_no', $referenceNo)
    ->get();

$oldValues = [
    'reference_no' => $referenceNo,
    'products' => $oldStockOuts->map(function ($stockOut) {
        return [
            'product_id' => $stockOut->product_id,
            'product_name' => $stockOut->product->product_name ?? null,
            'quantity' => $stockOut->quantity,
        ];
    })->values()->all(),
];

    DB::transaction(function () use ($validated, $referenceNo, &$savedProducts) {

        // Find and lock the existing transaction
        $oldStockOuts = StockOut::where('reference_no', $referenceNo)
            ->lockForUpdate()
            ->get();

        if ($oldStockOuts->isEmpty()) {
            throw ValidationException::withMessages([
                'reference_no' => 'Stock Out transaction not found.',
            ]);
        }

        // Restore quantities to their original batches
        foreach ($oldStockOuts as $oldStockOut) {

            $allocations = StockOutBatch::where(
                'stock_out_id',
                $oldStockOut->id
            )->lockForUpdate()->get();

            foreach ($allocations as $allocation) {

                $batch = StockBatch::where(
                    'id',
                    $allocation->stock_batch_id
                )->lockForUpdate()->first();

                if (!$batch) {
                    throw ValidationException::withMessages([
                        'products' => 'An original stock batch could not be found. Update cancelled.',
                    ]);
                }

                $batch->quantity_remaining = round(
                    (float) $batch->quantity_remaining +
                    (float) $allocation->quantity,
                    3
                );

                $batch->save();
                $allocation->delete();
            }

            $oldStockOut->delete();
        }

        // Save the updated products using FEFO
        foreach ($validated['products'] as $index => $item) {

            $product = Product::where('id', $item['product_id'])
                ->where('barcode', $item['barcode'])
                ->where('status', true)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    "products.$index.product_id" =>
                        'The barcode does not match the selected product.',
                ]);
            }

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
            $requestedQuantity = (float) $item['quantity'];

            if ($requestedQuantity > $availableStock) {
                throw ValidationException::withMessages([
                    "products.$index.quantity" =>
                        'Insufficient stock for ' . $product->product_name .
                        '. Available stock: ' . number_format($availableStock, 3),
                ]);
            }

            $stockOut = StockOut::create([
                'reference_no' => $referenceNo,
                'product_id' => $product->id,
                'quantity' => $requestedQuantity,
            ]);

            $remainingToDeduct = $requestedQuantity;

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

                StockOutBatch::create([
                    'stock_out_id' => $stockOut->id,
                    'stock_batch_id' => $batch->id,
                    'quantity' => $deductQuantity,
                ]);

                $remainingToDeduct = round(
                    $remainingToDeduct - $deductQuantity,
                    3
                );
            }

            $savedProducts[] = $product;

            $auditProducts[] = [
    'product_id' => $product->id,
    'product_name' => $product->product_name,
    'barcode' => $product->barcode,
    'quantity' => $requestedQuantity,
];
        }
    });


    $this->logActivity(
    'Updated',
    'Stock Out',
    'Updated stock under reference: ' . $referenceNo,
    $oldValues,
    [
        'reference_no' => $referenceNo,
        'products' => $auditProducts,
    ]
);

    foreach ($savedProducts as $product) {
        StockAlertService::checkMinimumStock($product);
    }

    // Delete Stock Out edit draft after successful update
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-out-edit-' . $referenceNo)
    ->delete();

    return redirect()
        ->route('stock-out.index')
        ->with('success', 'Stock Out transaction updated successfully!');
}


    public function destroy($referenceNo)
{
    $restoredProducts = [];

    $oldStockOuts = StockOut::with('product')
    ->where('reference_no', $referenceNo)
    ->get();

$oldValues = [
    'reference_no' => $referenceNo,
    'products' => $oldStockOuts->map(function ($stockOut) {
        return [
            'product_id' => $stockOut->product_id,
            'product_name' => $stockOut->product->product_name ?? null,
            'quantity' => $stockOut->quantity,
        ];
    })->values()->all(),
];

    DB::transaction(function () use ($referenceNo, &$restoredProducts) {

        $stockOuts = StockOut::where('reference_no', $referenceNo)
            ->lockForUpdate()
            ->get();

        if ($stockOuts->isEmpty()) {
            throw ValidationException::withMessages([
                'reference_no' => 'Stock Out transaction not found.',
            ]);
        }

        foreach ($stockOuts as $stockOut) {

            $restoredProducts[] = $stockOut->product;

            $allocations = StockOutBatch::where('stock_out_id', $stockOut->id)
                ->lockForUpdate()
                ->get();

            foreach ($allocations as $allocation) {

                $batch = StockBatch::where('id', $allocation->stock_batch_id)
                    ->lockForUpdate()
                    ->first();

                if ($batch) {
                    $batch->quantity_remaining = round(
                        (float) $batch->quantity_remaining +
                        (float) $allocation->quantity,
                        3
                    );

                    $batch->save();
                }

                $allocation->delete();
            }

            $stockOut->delete();
        }
    });



     $this->logActivity(
    'Deleted',
    'Stock Out',
    'Deleted stock under reference: ' . $referenceNo,
    $oldValues,
    null
);




    foreach ($restoredProducts as $product) {
        if ($product) {
            StockAlertService::checkMinimumStock($product);
        }
    }

    return redirect()
        ->route('stock-out.index')
        ->with('success', 'Stock Out transaction deleted and stock restored successfully!');
}


// Display Stock Out Report

}