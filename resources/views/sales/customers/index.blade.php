@extends('layouts.app')

@section('content')
<h1 class="text-2xl mb-6 font-bold">Customers</h1>

@if(session('success'))
    <div class="bg-green-200 p-2 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('customers.store') }}" class="grid grid-cols-3 gap-4 mb-6">
@csrf

    <input name="name" class="border p-2" placeholder="Customer Name" required>
    <input name="phone" class="border p-2" placeholder="Phone">
    <input name="email" class="border p-2" placeholder="Email">

    <button class="bg-blue-600 text-white px-4 py-2 col-span-3">
        Add Customer
    </button>

</form>

<table class="bg-white w-full shadow">
    <tr class="bg-gray-200">
        <th class="p-2 text-left">Name</th>
        <th class="p-2 text-left">Phone</th>
        <th class="p-2 text-left">Email</th>
    </tr>

    @foreach($customers as $c)
    <tr class="border-t">
        <td class="p-2">{{ $c->name }}</td>
        <td class="p-2">{{ $c->phone }}</td>
        <td class="p-2">{{ $c->email }}</td>
    </tr>
    @endforeach
</table>

@endsection
