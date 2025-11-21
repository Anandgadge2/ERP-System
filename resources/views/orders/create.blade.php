@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Create Order</h1>

<form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
    @csrf

    <input name="customer_name" class="border p-2 w-full" placeholder="Customer Name" required>

    <input name="product_name" class="border p-2 w-full" placeholder="Product Name" required>

    <input type="number" name="quantity" class="border p-2 w-full" placeholder="Quantity" required>

    <input type="number" name="amount" class="border p-2 w-full" placeholder="Total Amount" required>

    <button class="bg-green-600 text-white px-6 py-2 rounded">
        Save Order
    </button>
</form>

@endsection
