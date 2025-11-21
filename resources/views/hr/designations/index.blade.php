@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Designations</h1>

@if(session('success'))
<div class="bg-green-100 p-2 mb-4 rounded">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('designations.store') }}" class="grid grid-cols-3 gap-4 mb-8">
@csrf

    <input name="title" class="border p-2" placeholder="Designation" required>

    <select name="department_id" class="border p-2" required>
        <option value="">-- Select Department --</option>
        @foreach($departments as $dept)
            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
        @endforeach
    </select>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Add
    </button>

</form>


<table class="bg-white w-full shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2 text-left">ID</th>
        <th class="p-2 text-left">Designation</th>
        <th class="p-2 text-left">Department</th>
    </tr>

@foreach($designations as $desig)
    <tr class="border-t">
        <td class="p-2">{{ $desig->id }}</td>
        <td class="p-2">{{ $desig->title }}</td>
        <td class="p-2">{{ $desig->department->name }}</td>
    </tr>
@endforeach

</table>

<div class="mt-4">
    {{ $designations->links() }}
</div>

@endsection
