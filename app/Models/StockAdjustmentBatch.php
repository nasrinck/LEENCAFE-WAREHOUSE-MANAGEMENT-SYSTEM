<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustmentBatch extends Model
{
    protected $fillable = [
        'stock_adjustment_id',
        'stock_batch_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    public function stockAdjustment()
    {
        return $this->belongsTo(StockAdjustment::class);
    }

    public function stockBatch()
    {
        return $this->belongsTo(StockBatch::class);
    }
}