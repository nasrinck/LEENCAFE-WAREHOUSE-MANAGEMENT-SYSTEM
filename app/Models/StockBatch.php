<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockBatch extends Model
{
    protected $fillable = [
        'stock_in_id',
        'product_id',
        'supplier_id',
        'quantity_received',
        'quantity_remaining',
        'expiry_date',
    ];

    public function stockIn()
{
    return $this->belongsTo(StockIn::class)->withTrashed();
}

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}