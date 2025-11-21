@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-4">Employees</h1>

<a href="{{ route('employees.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Employee</a>

<form method="GET" class="mb-4 mt-4 rounded bg-gray-100 ">
    <select name="department_id" onchange="this.form.submit()" class="p-2 border">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
            <option value="{{ $dept->id }}">
                {{ $dept->name }}
            </option>
        @endforeach
    </select>
</form>



<table class="w-full mt-6 bg-white">
<tr class="border">
    <th class="p-2">Name</th>
    <th>Email</th>
    <th>Department</th>
    <th>Designation</th>
    <th>Salary</th>
</tr>

@foreach($employees as $emp)
<tr class="border">
    <td class="p-2">{{ $emp->name }}</td>
    <td>{{ $emp->email }}</td>
   <td>{{ $emp->department->name ?? 'N/A' }}</td>
<td>{{ $emp->designation->title ?? 'N/A' }}</td>

    <td>₹{{ $emp->salary }}</td>
</tr>
@endforeach
</table>

@endsection
