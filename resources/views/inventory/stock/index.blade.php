@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Stock Management</h1>

@if(session('success'))
<div class="bg-green-200 p-2 mb-4 rounded">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="bg-red-200 p-2 mb-4 rounded">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('stock.store') }}" class="grid grid-cols-4 gap-4 mb-8">
@csrf

<select name="product_id" class="border p-2">
    <option value="">Select Product</option>
    @foreach($products as $p)
        <option value="{{ $p->id }}">
            {{ $p->name }} ({{ $p->quantity }} in stock)
        </option>
    @endforeach
</select>

<input type="number" name="quantity" class="border p-2" placeholder="Quantity">

<select name="type" class="border p-2">
    <option value="IN">Stock In</option>
    <option value="OUT">Stock Out</option>
</select>

<button class="bg-blue-600 text-white px-4 py-2">
    Submit
</button>

</form>

<h2 class="text-xl font-bold mb-4">Transaction History</h2>

<table class="w-full bg-white shadow">
<tr class="bg-gray-200">
    <th class="p-2">Product</th>
    <th>Qty</th>
    <th>Type</th>
    <th>Date</th>
</tr>

@foreach($stocks as $s)
<tr class="border">
    <td class="p-2">{{ $s->product->name }}</td>
    <td>{{ $s->quantity }}</td>
    <td class="font-bold {{ $s->type == 'IN' ? 'text-green-600' : 'text-red-600' }}">
        {{ $s->type }}
    </td>
    <td>{{ $s->created_at->format('d M Y') }}</td>
</tr>
@endforeach
</table>

@endsection
