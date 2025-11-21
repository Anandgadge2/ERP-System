@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">INVOICE</h1>

<p class="mb-2"><strong>Customer:</strong> {{ $sale->customer->name }}</p>
<p class="mb-2"><strong>Date:</strong> {{ $sale->created_at->format('d M Y') }}</p>

<table class="w-full bg-white mt-6 border">
    <tr class="bg-gray-200">
        <th class="p-2 text-left">Product</th>
        <th class="p-2 text-left">Quantity</th>
        <th class="p-2 text-left">Price</th>
        <th class="p-2 text-left">Total</th>
    </tr>

    @foreach($items as $item)
    <tr class="border-t">
        <td class="p-2">{{ $item->product->name }}</td>
        <td class="p-2">{{ $item->quantity }}</td>
        <td class="p-2">₹{{ $item->price }}</td>
        <td class="p-2">₹{{ $item->quantity * $item->price }}</td>
    </tr>
    @endforeach
</table>

<h2 class="text-xl font-bold mt-6">
    Grand Total: ₹{{ $sale->total }}
</h2>

<a href="{{ route('payment.pay', $sale->id) }}"
   class="bg-blue-600 text-white px-4 py-2 inline-block mt-6 rounded">
    Pay with Stripe
</a>
<a href="{{ route('invoice.pdf', $sale->id) }}"
   class="bg-red-600 text-white px-4 py-2 inline-block mt-4">
   Download PDF Invoice
</a>

@endsection
