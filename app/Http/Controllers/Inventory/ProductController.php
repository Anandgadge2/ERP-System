<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inventory\{Product, Category, Supplier};

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $products = Product::with(['category','supplier'])->latest()->get();

    $categories = Category::all();
    $suppliers  = Supplier::all();

    // ✅ LOW STOCK LOGIC
    $lowStock = Product::where('quantity','<=',5)->count();

    return view('inventory.products.index', compact(
        'products',
        'categories',
        'suppliers',
        'lowStock'
    ));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
        'name'=>'required',
        'category_id'=>'required',
        'supplier_id'=>'required',
        'quantity'=>'required|numeric',
        'buy_price'=>'required|numeric',
        'sell_price'=>'required|numeric'
    ]);

    Product::create($request->all());

    return back()->with('success','Product added');
    }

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
