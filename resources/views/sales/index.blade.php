@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Sales</h1>

<table class="w-full">
@foreach($sales as $sale)
<tr>
    <td>Sale #{{ $sale->id }}</td>
    <td>₹{{ $sale->total }}</td>
</tr>
@endforeach

</table>
@endsection
