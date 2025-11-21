<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'customer_id',
        'total'
    ];

    // ✅ THIS WAS MISSING
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // ✅ Also useful for later
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
