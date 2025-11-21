<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price'
    ];

    public function product()
    {
        return $this->belongsTo(\App\Models\Inventory\Product::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
