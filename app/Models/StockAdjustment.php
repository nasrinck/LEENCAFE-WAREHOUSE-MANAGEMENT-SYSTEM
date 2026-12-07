<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    protected $fillable = [
        'adjustment_date',
        'product_id',
        'adjustment_type',
        'quantity',
        'reason',
    ];

    protected $casts = [
        'adjustment_date' => 'date',
        'quantity' => 'decimal:3',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function batches()
    {
        return $this->hasMany(StockAdjustmentBatch::class);
    }
}