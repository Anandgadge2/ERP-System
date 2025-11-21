@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Products</h1>


@if($lowStock > 0)
<div class="bg-red-200 p-2 mb-4 rounded">
    ⚠ {{ $lowStock }} product(s) are low in stock
</div>
@endif


<form method="POST" action="{{ route('products.store') }}" class="grid grid-cols-3 gap-4 mb-6">
@csrf

<input name="name" class="border p-2" placeholder="Product name">

<select name="category_id" class="border p-2">
    <option value="">Category</option>
    @foreach($categories as $c)
        <option value="{{ $c->id }}">{{ $c->name }}</option>
    @endforeach
</select>

<select name="supplier_id" class="border p-2">
    <option value="">Supplier</option>
    @foreach($suppliers as $s)
        <option value="{{ $s->id }}">{{ $s->name }}</option>
    @endforeach
</select>

<input name="quantity" type="number" class="border p-2" placeholder="Qty">
<input name="buy_price" class="border p-2" placeholder="Buy price">
<input name="sell_price" class="border p-2" placeholder="Sell price">

<button class="bg-blue-600 text-white px-4 py-2 col-span-3">Add Product</button>
</form>

<table class="w-full bg-white shadow">
<tr class="bg-gray-200">
<th class="p-2">Name</th>
<th>Category</th>
<th>Supplier</th>
<th>Qty</th>
<th>Buy</th>
<th>Sell</th>
</tr>

@foreach($products as $p)
<tr class="border">
<td class="p-2">{{ $p->name }}</td>
<td>{{ $p->category->name }}</td>
<td>{{ $p->supplier->name }}</td>
<td>{{ $p->quantity }}</td>
<td>{{ $p->buy_price }}</td>
<td>{{ $p->sell_price }}</td>
</tr>
@endforeach

</table>
@endsection
