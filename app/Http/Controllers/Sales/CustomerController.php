<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sales\Customer;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $customers = Customer::latest()->get();
    return view('sales.customers.index', compact('customers'));
}

public function store(Request $request)
{
    $request->validate(['name'=>'required']);
    Customer::create($request->all());
    return back()->with('success','Customer added');
}

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
