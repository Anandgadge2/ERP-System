<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HR\Designation;
use App\Models\HR\Department;

class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('hr.designations.index', [
            'designations' => Designation::with('department')->latest()->paginate(5),
            'departments'  => Department::all()
        ]);
    }

    
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
       $request->validate([
            'title' => 'required|unique:designations',
            'department_id' => 'required'
        ]);
        Designation::create($request->all());

        return back()->with('success', 'Designation added successfully');
    }

   
}
