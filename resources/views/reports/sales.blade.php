@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Sales Report</h1>

<div class="grid grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm">Total Sales</h2>
        <p class="text-2xl font-bold">{{ $totalSales }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm">Total Revenue</h2>
        <p class="text-2xl font-bold">₹{{ $totalRevenue }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm">Today's Sales</h2>
        <p class="text-2xl font-bold">₹{{ $todaySales }}</p>
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-sm">Monthly Sales</h2>
        <p class="text-2xl font-bold">₹{{ $monthlySales }}</p>
    </div>

</div>

<table class="w-full bg-white shadow">
<tr class="bg-gray-200">
    <th class="p-2">Invoice ID</th>
    <th>Amount</th>
    <th>Date</th>
</tr>

@foreach($sales as $sale)
<tr class="border-t">
    <td class="p-2">{{ $sale->id }}</td>
    <td>₹{{ $sale->total }}</td>
    <td>{{ $sale->created_at->format('d M Y') }}</td>
</tr>
@endforeach

</table>

@endsection
