<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    protected $fillable = [
    'barcode',
    'product_name',
    'category',
    'category_id',
    'unit',
    'unit_id',
    'description',
    'minimum_stock',
    'status',
];

    public function stockBatches()
{
    return $this->hasMany(StockBatch::class);
}
    

public function categoryRelation()
{
    return $this->belongsTo(Category::class, 'category_id');
}

public function unitRelation()
{
    return $this->belongsTo(Unit::class, 'unit_id');
}
}
