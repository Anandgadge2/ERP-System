<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
     protected $fillable = ['name','phone','email','address'];
}
