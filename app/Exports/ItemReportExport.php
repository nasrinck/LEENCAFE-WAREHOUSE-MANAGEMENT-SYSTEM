<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;

class ItemReportExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithCustomValueBinder
{
    protected $search;

    public function bindValue(Cell $cell, $value): bool
{
    // Force barcode column (B) to be stored as text
    if ($cell->getColumn() === 'B' && $cell->getRow() > 1) {
        $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
        return true;
    }

    return parent::bindValue($cell, $value);
}

    public function columnFormats(): array
{
    return [
        'B' => NumberFormat::FORMAT_TEXT,
    ];
}

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function collection()
    {
        return Product::with(['categoryRelation', 'unitRelation'])

            ->withSum([
                'stockBatches as available_stock' => function ($query) {

                    $query->where('quantity_remaining', '>', 0)
                        ->where(function ($q) {

                            $q->whereNull('expiry_date')
                                ->orWhereDate('expiry_date', '>=', today());

                        });

                }
            ], 'quantity_remaining')

            ->when($this->search, function ($query) {

                $query->where(function ($q) {

                    $q->where('product_name', 'like', '%' . $this->search . '%')
                      ->orWhere('barcode', 'like', '%' . $this->search . '%');

                });

            })

            ->orderBy('product_name')
            ->get()

            ->map(function ($product, $key) {

                return [

                    'sl_no' => $key + 1,

                    'barcode' => (string) $product->barcode,

                    'product_name' => $product->product_name,

                    'available_quantity' => $product->available_stock ?? 0,

                    'unit' => $product->unitRelation->unit_name
                        ?? $product->unit
                        ?? '-',

                    'category' => $product->categoryRelation->category_name
                        ?? $product->category
                        ?? '-',

                ];

            });
    }

    public function headings(): array
    {
        return [
            'SL NO',
            'BARCODE',
            'PRODUCT NAME',
            'AVAILABLE QUANTITY',
            'UNIT',
            'CATEGORY',
        ];
    }
}