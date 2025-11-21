<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Inventory\{Stock, Product};

class StockController extends Controller
{
    public function index()
    {
        return view('inventory.stock.index', [
            'products' => Product::all(),
            'stocks'   => Stock::with('product')->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|numeric|min:1',
            'type' => 'required'
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->type == 'OUT' && $product->quantity < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock available']);
        }

        Stock::create($request->all());

        if ($request->type == 'IN') {
            $product->increment('quantity', $request->quantity);
        } else {
            $product->decrement('quantity', $request->quantity);
        }

        return back()->with('success', 'Stock updated successfully');
    }
}
