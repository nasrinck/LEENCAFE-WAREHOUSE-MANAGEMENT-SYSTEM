<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\StockBatch;
use App\Models\StockOpening;

class StockReportController extends Controller
{
    // Display Stock Report
    public function index()
    {
        $totalProducts = Product::count();

        // Calculate current available stock for each product
        $productStock = function ($query) {
            $query->withSum([
                'stockBatches as available_stock' => function ($batchQuery) {
                    $batchQuery->where('quantity_remaining', '>', 0)
                        ->where(function ($q) {
                            $q->whereNull('expiry_date')
                              ->orWhereDate('expiry_date', '>=', today());
                        });
                }
            ], 'quantity_remaining');
        };

        // Stock In History
        $stockIns = StockIn::with([
            'product' => $productStock,
            'supplier'
        ])
        ->latest()
        ->paginate(10, ['*'], 'stock_in_page');

        // Stock Out History
        $stockOuts = StockOut::with([
            'product' => $productStock
        ])
        ->latest()
        ->paginate(10, ['*'], 'stock_out_page');

        return view('stock-report.index', compact(
            'totalProducts',
            'stockIns',
            'stockOuts'
        ));
    }

    // Display all details for one product
    public function showProduct($id)
    {
        $product = Product::withTrashed()
            ->with(['categoryRelation', 'unitRelation'])
            ->withSum([
                'stockBatches as available_stock' => function ($query) {
                    $query->where('quantity_remaining', '>', 0)
                        ->where(function ($q) {
                            $q->whereNull('expiry_date')
                              ->orWhereDate('expiry_date', '>=', today());
                        });
                }
            ], 'quantity_remaining')
            ->findOrFail($id);

        // Complete Stock In history, including soft-deleted records
        $stockIns = StockIn::withTrashed()
            ->with(['supplier', 'stockBatch'])
            ->where('product_id', $id)
            ->latest()
            ->get();

        // Complete Stock Out history
        $stockOuts = StockOut::with([
            'batches.stockBatch.supplier'
        ])
            ->where('product_id', $id)
            ->latest()
            ->get();

        return view('stock-report.product-details', compact(
            'product',
            'stockIns',
            'stockOuts'
        ));
    }


    // Display Stock Opening Report
public function stockOpeningReport()
{
    $stockOpenings = StockOpening::with('product')
        ->latest()
        ->paginate(10);

    return view('reports.stock-opening', compact('stockOpenings'));
}


// Display Stock In Report
public function stockInReport(Request $request)
{
    $search = $request->input('search');

    $stockIns = StockIn::query()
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

    return view('reports.stock-in', compact('stockIns'));
}



// Display Stock In details by Reference Number
public function showStockIn($id)
{
    $stockIns = StockIn::with([
        'product' => function ($query) {
            $query->withTrashed();
        },
        'supplier',
        'stockBatch',
    ])
    ->where('reference_no', $id)
    ->latest()
    ->get();

    if ($stockIns->isEmpty()) {
        abort(404, 'Stock In record not found.');
    }

    return view('reports.stock-in-details', compact('stockIns'));
}


public function stockOutReport(Request $request)
{
    $search = $request->input('search');

  $stockOuts = StockOut::query()
    ->whereNotNull('reference_no')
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

    return view('reports.stock-out', compact('stockOuts', 'search'));
}


// Display Stock Out details by Reference Number
public function showStockOut($id)
{
    $stockOuts = StockOut::with([
        'product' => function ($query) {
            $query->withTrashed();
        },
        'batches.stockBatch.product',
        'batches.stockBatch.supplier',
    ])
    ->where('reference_no', $id)
    ->latest()
    ->get();

    if ($stockOuts->isEmpty()) {
        abort(404, 'Stock Out record not found.');
    }

    return view('reports.stock-out-details', compact('stockOuts'));
}
}