<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
     protected $fillable = ['title', 'department_id'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
