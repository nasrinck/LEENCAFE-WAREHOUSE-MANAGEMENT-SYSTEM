<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockIn;
use App\Models\StockBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\StockAlertService;
use Illuminate\Validation\ValidationException;
use App\Models\Category;
use App\Models\Unit;
use App\Traits\LogsActivity;
use App\Models\FormDraft;


class StockInController extends Controller
{
     use LogsActivity;
    // Display Stock In page
    public function index(Request $request)
{
    $search = $request->input('search');

    $query = StockIn::query()
        ->selectRaw('
            reference_no,
            MIN(created_at) as stock_date,
            COUNT(DISTINCT product_id) as total_products,
            MIN(supplier_id) as supplier_id
        ')
        ->when($search, function ($query) use ($search) {
            $query->where('reference_no', 'LIKE', '%' . $search . '%');
        })
        ->groupBy('reference_no')
        ->orderByDesc('stock_date');

    $stockIns = $query->paginate(10)->withQueryString();

    $supplierIds = $stockIns->getCollection()
        ->pluck('supplier_id')
        ->unique();

    $suppliers = Supplier::whereIn('id', $supplierIds)
        ->get()
        ->keyBy('id');

    return view('stock-in.index', compact('stockIns', 'suppliers', 'search'));
}



public function create()
{
    $suppliers = Supplier::where('status', true)
        ->orderBy('supplier_name')
        ->get();

    $categories = Category::where('status', true)
        ->orderBy('category_name')
        ->get();

    $units = Unit::where('status', true)
        ->orderBy('unit_name')
        ->get();

    return view('stock-in.form', compact(
        'suppliers',
        'categories',
        'units'
    ));
}

public function edit($referenceNo)
{
    // Get all product rows belonging to this Stock In reference.
    $stockIns = StockIn::where('reference_no', $referenceNo)
        ->with('stockBatch')
        ->get();

    if ($stockIns->isEmpty()) {
        abort(404, 'Stock In record not found.');
    }

    // All suppliers for the dropdown.
    $suppliers = Supplier::orderBy('supplier_name')->get();
    $categories = Category::orderBy('category_name')->get();
    $units = Unit::orderBy('unit_name')->get();

    // Get the supplier from the first row.
    $stockInSupplierId = $stockIns->first()->supplier_id;

    // Prepare existing product details for the form.
    $existingProducts = [];

    foreach ($stockIns as $stockIn) {
        // withTrashed() also finds products that were soft-deleted.
        $product = Product::withTrashed()->with([
            'categoryRelation',
            'unitRelation'
        ])->find($stockIn->product_id);

        if (!$product) {
            continue;
        }


$availableStock = StockBatch::where('product_id', $product->id)
    ->where('quantity_remaining', '>', 0)
    ->where(function ($query) {
        $query->whereNull('expiry_date')
              ->orWhereDate('expiry_date', '>=', today());
    })
    ->sum('quantity_remaining');

        

        $existingProducts[] = [
            'id' => $product->id,
            'barcode' => $product->barcode,
            'product_name' => $product->product_name,
            'category' => $product->categoryRelation->category_name
                ?? $product->category ?? '-',
            'available_stock' => $availableStock,
            'unit' => $product->unitRelation->unit_name
                ?? $product->unit ?? '-',
            'quantity' => $stockIn->quantity,
            'expiry_date' => $stockIn->expiry_date,
        ];
    }

    $editingReference = $referenceNo;

   return view('stock-in.form', compact(
    'suppliers',
    'categories',
    'units',
    'stockInSupplierId',
    'editingReference',
    'existingProducts'
));
}

    // Search products using barcode or product name
    public function lookupProduct(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $search = trim($request->search);

        $products = Product::with([
                'categoryRelation',
                'unitRelation'
            ])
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
              ->orWhereDate('expiry_date', '>=', today());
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

    'available_stock' => $availableStock,
];

            }),
        ]);
    }




    public function checkReference(Request $request)
{
    $referenceNo = trim($request->input('reference_no', ''));

    $currentReference = $request->input('current_reference');

    if ($referenceNo === '') {
        return response()->json([
            'exists' => false,
            'message' => '',
        ]);
    }

    $query = StockIn::where('reference_no', $referenceNo);

    // Allow the existing reference number when editing.
    if ($currentReference) {
        $query->where('reference_no', '!=', $currentReference);
    }

    $exists = $query->exists();

    return response()->json([
        'exists' => $exists,
        'message' => $exists
            ? 'This Reference Number already exists. Please use a new one.'
            : 'Reference Number is available.',
    ]);
}

    // Save multiple products in one Stock In entry
    public function store(Request $request)
    {
        $validated = $request->validate([

            'supplier_id' => 'required|exists:suppliers,id',

            'reference_no' => 'required|string|max:255',

            'products' => 'required|array|min:1',

            'products.*.product_id' => 'required|exists:products,id',

            'products.*.barcode' => 'required|string',

            'products.*.quantity' => 'required|numeric|gt:0',

            'products.*.expiry_date' => 'nullable|date|after_or_equal:today',

        ]);

       // Prevent reusing a Reference Number from an earlier Stock In entry.
if (StockIn::where('reference_no', $validated['reference_no'])->exists()) {
    return back()
        ->withInput()
        ->withErrors([
            'reference_no' => 'This Reference Number already exists. Please use a new one.',
        ]);
}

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
                'products.' . $index . '.product_id' =>
                    'Product barcode does not match the selected product.',
            ]);
    }

    $productsToSave[] = [
        'product' => $product,
        'quantity' => $item['quantity'],
        'expiry_date' => $item['expiry_date'] ?? null,
    ];
}


        // Save all products together
        DB::transaction(function () use ($validated, $productsToSave) {

            foreach ($productsToSave as $item) {

                $product = $item['product'];

                // Create Stock In record
                $stockIn = StockIn::create([

                    'reference_no' => $validated['reference_no'],

                    'product_id' => $product->id,

                    'supplier_id' => $validated['supplier_id'],

                    'quantity' => $item['quantity'],

                    'expiry_date' => $item['expiry_date'],

                ]);


                // Create Stock Batch
                StockBatch::create([

                    'stock_in_id' => $stockIn->id,

                    'product_id' => $product->id,

                    'supplier_id' => $validated['supplier_id'],

                    'quantity_received' => $item['quantity'],

                    'quantity_remaining' => $item['quantity'],

                    'expiry_date' => $item['expiry_date'],

                ]);

            }

        });


       
        $newValues = [
    'reference_no' => $validated['reference_no'],
    'supplier_id' => $validated['supplier_id'],
    'products' => collect($productsToSave)->map(function ($item) {
        return [
            'product_id' => $item['product']->id,
            'product_name' => $item['product']->product_name,
            'barcode' => $item['product']->barcode,
            'quantity' => $item['quantity'],
            'expiry_date' => $item['expiry_date'],
        ];
    })->values()->all(),
];

$this->logActivity(
    'Created',
    'Stock In',
    'Received stock under reference: ' . $validated['reference_no'],
    null,
    $newValues
);



        // Check minimum stock alerts
        $uniqueProducts = collect($productsToSave)
            ->pluck('product')
            ->unique('id');

        foreach ($uniqueProducts as $product) {

            StockAlertService::checkMinimumStock($product);

        }


        // Delete the saved Stock In draft after successful submission
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-in-create')
    ->delete();

        return redirect()
            ->route('stock-in.index')
            ->with('success', 'Stock received successfully!');
    }


    

public function update(Request $request, $referenceNo)
{
    $validated = $request->validate([
        'supplier_id' => 'required|exists:suppliers,id',
        'reference_no' => 'required|string|max:255',
        'products' => 'required|array|min:1',
        'products.*.product_id' => 'required|exists:products,id',
        'products.*.barcode' => 'required|string',
        'products.*.quantity' => 'required|numeric|gt:0',
        'products.*.expiry_date' => 'nullable|date',
    ]);

    $productsToCheck = [];

    foreach ($validated['products'] as $index => $item) {
        $product = Product::withTrashed()
            ->where('id', $item['product_id'])
            ->where('barcode', $item['barcode'])
            ->first();

        if (!$product) {
            throw ValidationException::withMessages([
                'products.' . $index . '.product_id' =>
                    'Product barcode does not match the selected product.',
            ]);
        }

        $productsToCheck[] = [
            'product' => $product,
            'quantity' => $item['quantity'],
            'expiry_date' => $item['expiry_date'] ?? null,
        ];
    }

    $productsForAlerts = [];


$oldStockIns = StockIn::with('product')
    ->where('reference_no', $referenceNo)
    ->get();

$oldValues = [
    'reference_no' => $referenceNo,
    'products' => $oldStockIns->map(function ($stockIn) {
        return [
            'product_id' => $stockIn->product_id,
            'product_name' => $stockIn->product->product_name ?? null,
            'quantity' => $stockIn->quantity,
            'expiry_date' => $stockIn->expiry_date,
        ];
    })->values()->all(),
];



    DB::transaction(function () use (
    $referenceNo,
    $validated,
    $productsToCheck,
    $oldValues,
    &$productsForAlerts
)  {
        $existingStockIns = StockIn::where('reference_no', $referenceNo)
            ->lockForUpdate()
            ->get();

        if ($existingStockIns->isEmpty()) {
            abort(404, 'Stock In record not found.');
        }

        // The new reference number must not belong to another entry.
        if (
            $validated['reference_no'] !== $referenceNo &&
            StockIn::where('reference_no', $validated['reference_no'])->exists()
        ) {
            throw ValidationException::withMessages([
                'reference_no' => 'This Reference Number already exists.',
            ]);
        }
         
        $newStockIns = StockIn::with('product')
    ->where('reference_no', $validated['reference_no'])
    ->get();

$newValues = [
    'reference_no' => $validated['reference_no'],
    'supplier_id' => $validated['supplier_id'],
    'products' => $newStockIns->map(function ($stockIn) {
        return [
            'product_id' => $stockIn->product_id,
            'product_name' => $stockIn->product->product_name ?? null,
            'quantity' => $stockIn->quantity,
            'expiry_date' => $stockIn->expiry_date,
        ];
    })->values()->all(),
];

$this->logActivity(
    'Updated',
    'Stock In',
    'Updated stock under reference: ' . $validated['reference_no'],
    $oldValues,
    $newValues
);
        // Index existing entries by product ID.
        $existingByProduct = $existingStockIns->keyBy('product_id');

        $submittedProductIds = collect($productsToCheck)
            ->pluck('product.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        /*
         * 1. Update existing products or create new ones.
         */
        foreach ($productsToCheck as $item) {
            $product = $item['product'];

            $stockIn = $existingByProduct->get($product->id);

            if ($stockIn) {
                $batch = StockBatch::where('stock_in_id', $stockIn->id)
                    ->lockForUpdate()
                    ->first();

                if (!$batch) {
                    throw ValidationException::withMessages([
                        'products' =>
                            'A stock batch is missing for product: ' .
                            $product->product_name .
                            '. Please check this record before editing.',
                    ]);
                }

                $usedQuantity = DB::table('stock_out_batches')
    ->where('stock_batch_id', $batch->id)
    ->sum('quantity');

$adjustedQuantity = DB::table('stock_adjustment_batches')
    ->join(
        'stock_adjustments',
        'stock_adjustment_batches.stock_adjustment_id',
        '=',
        'stock_adjustments.id'
    )
    ->where('stock_adjustment_batches.stock_batch_id', $batch->id)
    ->where('stock_adjustments.adjustment_type', 'decrease')
    ->sum('stock_adjustment_batches.quantity');

                if ((float) $item['quantity'] < (float) $usedQuantity) {
                    throw ValidationException::withMessages([
                        'products' =>
                            'The new quantity for ' . $product->product_name .
                            ' cannot be less than the quantity already issued in Stock Out (' .
                            $usedQuantity . ').',
                    ]);
                }

                $stockIn->update([
                    'supplier_id' => $validated['supplier_id'],
                    'reference_no' => $validated['reference_no'],
                    'quantity' => $item['quantity'],
                    'expiry_date' => $item['expiry_date'],
                ]);

                $batch->update([
                    'supplier_id' => $validated['supplier_id'],
                    'quantity_received' => $item['quantity'],
                    'quantity_remaining' =>
    (float) $item['quantity']
    - (float) $usedQuantity
    - (float) $adjustedQuantity,
                    'expiry_date' => $item['expiry_date'],
                ]);
            } else {
                // New product added while editing.
                if ($product->trashed() || !$product->status) {
                    throw ValidationException::withMessages([
                        'products' =>
                            'You cannot add an inactive or deleted product: ' .
                            $product->product_name,
                    ]);
                }

                $stockIn = StockIn::create([
                    'reference_no' => $validated['reference_no'],
                    'product_id' => $product->id,
                    'supplier_id' => $validated['supplier_id'],
                    'quantity' => $item['quantity'],
                    'expiry_date' => $item['expiry_date'],
                ]);

                StockBatch::create([
                    'stock_in_id' => $stockIn->id,
                    'product_id' => $product->id,
                    'supplier_id' => $validated['supplier_id'],
                    'quantity_received' => $item['quantity'],
                    'quantity_remaining' => $item['quantity'],
                    'expiry_date' => $item['expiry_date'],
                ]);
            }

            $productsForAlerts[$product->id] = $product;
        }

        /*
         * 2. Remove products removed from the edit form.
         * Do not remove batches already used in Stock Out.
         */
        foreach ($existingStockIns as $stockIn) {
            if (in_array((int) $stockIn->product_id, $submittedProductIds, true)) {
                continue;
            }

            $batch = StockBatch::where('stock_in_id', $stockIn->id)
                ->lockForUpdate()
                ->first();

            if (!$batch) {
                throw ValidationException::withMessages([
                    'products' =>
                        'A stock batch is missing. The removed product cannot be safely deleted.',
                ]);
            }

            $hasStockOut = DB::table('stock_out_batches')
                ->where('stock_batch_id', $batch->id)
                ->exists();

            if ($hasStockOut) {
                $productName = Product::withTrashed()
                    ->find($stockIn->product_id)?->product_name ?? 'Unknown product';

                throw ValidationException::withMessages([
                    'products' =>
                        $productName .
                        ' has already been used in Stock Out and cannot be removed.',
                ]);
            }

            $batch->delete();
            $stockIn->delete();
        }
    });

    foreach ($productsForAlerts as $product) {
        StockAlertService::checkMinimumStock($product);
    }


    // Delete the saved edit draft after successful update
FormDraft::where('user_id', auth()->id())
    ->where('form_key', 'stock-in-edit-' . $referenceNo)
    ->delete();

    return redirect()->route('stock-in.index')
        ->with('success', 'Stock In updated successfully!');
}




public function destroy($referenceNo)
{
    $stockIns = StockIn::where('reference_no', $referenceNo)->get();

    $oldValues = [
    'reference_no' => $referenceNo,
    'products' => $stockIns->map(function ($stockIn) {
        return [
            'product_id' => $stockIn->product_id,
            'quantity' => $stockIn->quantity,
            'expiry_date' => $stockIn->expiry_date,
        ];
    })->values()->all(),
];

    if ($stockIns->isEmpty()) {
        abort(404, 'Stock In record not found.');
    }

    DB::transaction(function () use ($stockIns) {

        // Soft-delete all product rows under this reference number.
        foreach ($stockIns as $stockIn) {
            $stockIn->delete();
        }

    });

    $this->logActivity(
    'Deleted',
    'Stock In',
    'Deleted stock under reference: ' . $referenceNo,
    $oldValues,
    null
);

    return redirect()->route('stock-in.index')
        ->with('success', 'Stock In entry moved to Deleted Stock In successfully!');
}



public function deleted(Request $request)
{
    $search = $request->input('search');

    $stockIns = StockIn::onlyTrashed()
        ->selectRaw('
            reference_no,
            MIN(deleted_at) as deleted_date,
            COUNT(DISTINCT product_id) as total_products,
            MIN(supplier_id) as supplier_id
        ')
        ->when($search, function ($query) use ($search) {
            $query->where('reference_no', 'LIKE', '%' . $search . '%');
        })
        ->groupBy('reference_no')
        ->orderByDesc('deleted_date')
        ->paginate(10)
        ->withQueryString();

    $supplierIds = $stockIns->getCollection()
        ->pluck('supplier_id')
        ->unique();

    $suppliers = Supplier::whereIn('id', $supplierIds)
        ->get()
        ->keyBy('id');

    return view('stock-in.deleted', compact(
        'stockIns',
        'suppliers',
        'search'
    ));
}

public function restore($referenceNo)
{
    $stockIns = StockIn::onlyTrashed()
        ->where('reference_no', $referenceNo)
        ->get();


        $restoredValues = [
    'reference_no' => $referenceNo,
    'products' => $stockIns->map(function ($stockIn) {
        return [
            'product_id' => $stockIn->product_id,
            'quantity' => $stockIn->quantity,
            'expiry_date' => $stockIn->expiry_date,
        ];
    })->values()->all(),
];


    if ($stockIns->isEmpty()) {
        abort(404, 'Deleted Stock In record not found.');
    }

    DB::transaction(function () use ($stockIns) {

        foreach ($stockIns as $stockIn) {
            $stockIn->restore();
        }

    });


    $this->logActivity(
    'Restored',
    'Stock In',
    'Restored stock under reference: ' . $referenceNo,
    null,
    $restoredValues
);

    return redirect()->route('stock-in.deleted')
        ->with('success', 'Stock In entry restored successfully!');
}


    // Add new supplier through Stock In page
    public function storeSupplier(Request $request)
    {
        $validated = $request->validate([

            'supplier_name' => 'required|string|max:255',

            'contact_person' => 'nullable|string|max:255',

            'phone' => 'nullable|string|max:50',

            'email' => 'nullable|email|max:255',

            'address' => 'nullable|string',

        ]);

        $supplier = Supplier::create([

            'supplier_name' => $validated['supplier_name'],

            'contact_person' => $validated['contact_person'] ?? null,

            'phone' => $validated['phone'] ?? null,

            'email' => $validated['email'] ?? null,

            'address' => $validated['address'] ?? null,

            'status' => true,

        ]);

        return response()->json([

            'success' => true,

            'message' => 'Supplier added successfully!',

            'supplier' => [
                'id' => $supplier->id,
                'supplier_name' => $supplier->supplier_name,
            ],

        ]);
    }
}