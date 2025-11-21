<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Model;
use App\Models\HR\Department;
use App\Models\HR\Designation;

class Employee extends Model
{
   protected $fillable = [
    'name', 'email', 'phone', 'department', 'joining_date', 'salary'
];
public function department()
{
    return $this->belongsTo(Department::class);
}

public function designation()
{
    return $this->belongsTo(Designation::class);
}

}
