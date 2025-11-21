@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Suppliers</h1>

<form method="POST" action="{{ route('suppliers.store') }}" class="grid grid-cols-2 gap-4 mb-6">
@csrf
<input name="name" class="border p-2" placeholder="Name" required>
<input name="phone" class="border p-2" placeholder="Phone">
<input name="email" class="border p-2" placeholder="Email">
<input name="address" class="border p-2" placeholder="Address">
<button class="bg-blue-600 text-white px-4 py-2 col-span-2">Add</button>
</form>

<table class="w-full bg-white shadow">
<tr class="bg-gray-200">
<th class="p-2">Name</th>
<th>Phone</th>
<th>Email</th>
</tr>

@foreach($suppliers as $s)
<tr class="border">
<td class="p-2">{{ $s->name }}</td>
<td>{{ $s->phone }}</td>
<td>{{ $s->email }}</td>
</tr>
@endforeach

</table>
@endsection
