<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOutBatch extends Model
{
    protected $fillable = [
        'stock_out_id',
        'stock_batch_id',
        'quantity',
    ];

    public function stockOut()
    {
        return $this->belongsTo(StockOut::class);
    }

    public function stockBatch()
    {
        return $this->belongsTo(StockBatch::class);
    }
}