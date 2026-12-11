<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Exports\ItemReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemReportController extends Controller
{
    // Display Item Report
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
                      ->orWhere('barcode', 'like', '%' . $search . '%');

                });

            })

            ->orderBy('product_name')
            ->paginate(10)
            ->withQueryString();

        return view('item-report.index', compact('products', 'search'));
    }


    // Export Item Report to Excel
    public function exportExcel(Request $request)
    {
        $search = $request->search;

        return Excel::download(
            new ItemReportExport($search),
            'LEENCAFE_Item_Report.xlsx'
        );
    }
}