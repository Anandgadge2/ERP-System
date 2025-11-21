<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HR\Employee;
use App\Models\HR\Department;
use App\Models\HR\Designation;

class EmployeeController extends Controller
{
    
    public function index(Request $request)
    {
        $employees = Employee::when($request->department_id, function($q) use ($request){
        $q->where('department_id', $request->department_id);
    })->with(['department','designation'])->latest()->get();

    $departments = Department::all();

    return view('hr.employees.index', compact('employees','departments'));
  }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
 return view('hr.employees.create', [
        'departments' => Department::all(),
        'designations' => Designation::all()
    ]);    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
    'name' => 'required',
    'email' => 'required|unique:employees',
    'salary' => 'required|numeric',
    'department_id' => 'required',
    'designation_id' => 'required',
]);

    Employee::create($request->all());

    return redirect()->route('employees.index')
                     ->with('success','Employee added successfully');
    }

    
}
