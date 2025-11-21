<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sales\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    // ✅ THIS IS WHAT YOU WERE MISSING
    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'product_name'  => 'required|string',
            'quantity'      => 'required|integer|min:1',
            'amount'        => 'required|numeric'
        ]);

        Order::create([
            'customer_name' => $request->customer_name,
            'product_name'  => $request->product_name,
            'quantity'      => $request->quantity,
            'amount'        => $request->amount,
            'status'        => 'Pending'
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order updated successfully!');
    }
}
