<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpening extends Model
{
    protected $fillable = [
        'opening_date',
        'product_id',
        'stock_batch_id',
        'opening_quantity',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'opening_quantity' => 'decimal:3',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stockBatch()
    {
        return $this->belongsTo(StockBatch::class);
    }
}