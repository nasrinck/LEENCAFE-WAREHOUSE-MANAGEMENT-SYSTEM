<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockIn extends Model
{
        use SoftDeletes;
    protected $fillable = [
        'reference_no',
        'product_id',
        'supplier_id',
        'quantity',
        'expiry_date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

   

    public function stockBatch()
{
    return $this->hasOne(StockBatch::class);
}
}