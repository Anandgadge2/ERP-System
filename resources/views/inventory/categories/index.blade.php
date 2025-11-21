@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Product Categories</h1>

@if(session('success'))
<div class="bg-green-200 p-2 mb-4 rounded">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('categories.store') }}" class="flex gap-2 mb-6">
@csrf
    <input name="name" class="border p-2 w-1/3" placeholder="Category name" required>
    <button class="bg-blue-600 text-white px-4 py-2">Add</button>
</form>

<table class="bg-white w-full shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">ID</th>
        <th class="p-2">Name</th>
    </tr>

@foreach($categories as $cat)
    <tr class="border-t">
        <td class="p-2">{{ $cat->id }}</td>
        <td class="p-2">{{ $cat->name }}</td>
    </tr>
@endforeach

</table>
@endsection
