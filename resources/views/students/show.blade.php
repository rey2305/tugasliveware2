@extends('layouts.app')

@section('content')

<h2 class="mb-4">Student Detail</h2>

<div class="card bg-dark text-light">
    <div class="card-body">

        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Phone:</strong> {{ $student->phone }}</p>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-info">Edit</a>

    </div>
</div>

@endsection