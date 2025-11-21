@extends('layouts.app')

@section('content')
<h1 class="text-2xl mb-6 font-bold">Create Sale</h1>

@if($errors->any())
    <div class="bg-red-200 p-2 mb-4 rounded">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('sales.store') }}" class="grid grid-cols-3 gap-4">
    @csrf

    <!-- Customer Dropdown -->
    <select name="customer_id" class="border p-2" required>
        <option value="">Select Customer</option>
        @foreach($customers as $c)
            <option value="{{ $c->id }}">
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    <!-- Product Dropdown -->
    <select name="product_id" class="border p-2" required>
        <option value="">Select Product</option>
        @foreach($products as $p)
            <option value="{{ $p->id }}">
                {{ $p->name }} ({{ $p->quantity }} in stock)
            </option>
        @endforeach
    </select>

    <!-- Quantity -->
    <input
        type="number"
        name="quantity"
        class="border p-2"
        placeholder="Quantity"
        min="1"
        required
    >

    <!-- Submit -->
    <button class="bg-green-600 text-white px-4 py-2 col-span-3">
        Generate Invoice
    </button>

</form>
@endsection
