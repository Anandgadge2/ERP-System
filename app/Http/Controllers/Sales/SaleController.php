<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sales\{Sale, SaleItem, Customer};
use App\Models\Inventory\Product;


class SaleController extends Controller
{
     public function index()
    {
        return view('sales.create', [
            'customers' => Customer::all(),
            'products' => Product::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'product_id'  => 'required',
            'quantity'    => 'required|numeric|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if($product->quantity < $request->quantity){
            return back()->withErrors(['quantity'=>'Not enough stock']);
        }

        $total = $product->sell_price * $request->quantity;

        $sale = Sale::create([
            'customer_id'=>$request->customer_id,
            'total'=>$total
        ]);

        SaleItem::create([
            'sale_id'=>$sale->id,
            'product_id'=>$product->id,
            'quantity'=>$request->quantity,
            'price'=>$product->sell_price
        ]);

        $product->decrement('quantity', $request->quantity);

        return redirect()->route('sales.invoice', $sale->id);
    }

    public function invoice($id)
    {
        $sale = Sale::with(['customer'])->findOrFail($id);
        $items = SaleItem::with('product')->where('sale_id',$id)->get();

        return view('sales.invoice', compact('sale','items'));
    }
}
