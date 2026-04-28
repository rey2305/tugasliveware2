@extends('layouts.app')

@section('content')

<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Name">
    </div>

    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email">
    </div>

    <div class="mb-3">
        <input type="text" name="phone" class="form-control" placeholder="Phone">
    </div>

    <button class="btn btn-success">Submit</button>
</form>

@endsection