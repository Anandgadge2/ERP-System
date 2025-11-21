<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; }
        table { width:100%; border-collapse: collapse; }
        td, th { border:1px solid #000; padding:8px; }
    </style>
</head>
<body>

<h2>INVOICE</h2>
<p>Invoice ID: {{ $sale->id }}</p>
<p>Customer: {{ $sale->customer->name }}</p>
<p>Date: {{ $sale->created_at->format('d M Y') }}</p>

<table>
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Total</th>
</tr>

@foreach($items as $item)
<tr>
    <td>{{ $item->product->name }}</td>
    <td>{{ $item->quantity }}</td>
    <td>{{ $item->price }}</td>
    <td>{{ $item->quantity * $item->price }}</td>
</tr>
@endforeach
</table>

<h3>Total: ₹{{ $sale->total }}</h3>

</body>
</html>
