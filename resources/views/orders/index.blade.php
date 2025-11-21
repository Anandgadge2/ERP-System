@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Orders</h1>

<a href="{{ route('orders.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Create Order
</a>

<table class="w-full border-collapse mt-4">
    <tr class="bg-gray-200">
        <th class="p-2 border">Customer</th>
        <th class="p-2 border">Product</th>
        <th class="p-2 border">Quantity</th>
        <th class="p-2 border">Amount</th>
        <th class="p-2 border">Status</th>
    </tr>

@foreach($orders as $order)
<tr>
    <td class="p-2 border">{{ $order->customer_name }}</td>
    <td class="p-2 border">{{ $order->product_name }}</td>
    <td class="p-2 border">{{ $order->quantity }}</td>
    <td class="p-2 border">₹{{ $order->amount }}</td>
    <td class="p-2 border">{{ $order->status }}</td>
</tr>
@endforeach

</table>

@endsection
