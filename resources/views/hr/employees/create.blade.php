@extends('layouts.app')

@section('content')

<h1 class="text-xl mb-4 font-bold">Add Employee</h1>

<form method="POST" action="{{ route('employees.store') }}" class="space-y-4">
@csrf

<input name="name" placeholder="Name" class="w-full p-2 border">
<input name="email" placeholder="Email" class="w-full p-2 border">
<input name="phone" placeholder="Phone" class="w-full p-2 border">
<select name="department_id" class="w-full p-2 border">
    <option value="">Select Department</option>
    @foreach($departments as $dept)
        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
    @endforeach
</select>

<select name="designation_id" class="w-full p-2 border">
    <option value="">Select Designation</option>
    @foreach($designations as $desig)
        <option value="{{ $desig->id }}">{{ $desig->title }}</option>
    @endforeach
</select>
<input type="date" name="joining_date" class="w-full p-2 border">
<input name="salary" placeholder="Salary" class="w-full p-2 border">

<button class="bg-green-600 text-white px-4 py-2 rounded">Save</button>

</form>
@endsection
