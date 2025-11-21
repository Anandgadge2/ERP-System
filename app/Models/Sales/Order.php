<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'product_name',
        'quantity',
        'amount',
        'status',
    ];
}
