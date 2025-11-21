@extends('layouts.app')

@section('content')

<div class="bg-green-100 p-6 rounded shadow text-center">
    <h1 class="text-2xl font-bold mb-4 text-green-700">
        ✅ Payment Successful
    </h1>

    <p class="mb-4">
        Invoice #{{ $sale->id }} has been paid successfully.
    </p>

    <p class="text-xl font-bold">
        Amount: ₹{{ $sale->total }}
    </p>

    <a href="/sales" class="inline-block mt-6 bg-blue-600 text-white px-4 py-2 rounded">
        Create New Sale
    </a>
</div>

@endsection
