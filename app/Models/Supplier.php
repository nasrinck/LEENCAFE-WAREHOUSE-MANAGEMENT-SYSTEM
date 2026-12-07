<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StockBatch;

class Supplier extends Model
{
    protected $fillable = [
        'supplier_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status',
    ];

    public function stockBatches()
{
    return $this->hasMany(StockBatch::class, 'supplier_id');
}
}
