@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Departments</h1>

@if(session('success'))
    <div class="bg-green-200 p-2 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('departments.store') }}" class="flex gap-2 mb-6">
@csrf
    <input name="name" class="border p-2 w-1/3" placeholder="Department name" required>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>
</form>

<table class="bg-white w-full shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2 text-left">ID</th>
        <th class="p-2 text-left">Name</th>
    </tr>

@foreach($departments as $dept)
    <tr class="border-t">
        <td class="p-2">{{ $dept->id }}</td>
        <td class="p-2">{{ $dept->name }}</td>
    </tr>
@endforeach

</table>

@endsection
