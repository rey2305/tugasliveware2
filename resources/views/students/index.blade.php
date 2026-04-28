@extends('layouts.app')

@section('content')

<h2 class="mb-4">Students List</h2>

<a href="{{ route('students.create') }}" class="btn btn-outline-info mb-3">
    Add Student
</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-dark table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th width="200px">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a class="btn btn-warning btn-sm" href="{{ route('students.show',$student->id) }}">View</a>
                <a class="btn btn-info btn-sm" href="{{ route('students.edit',$student->id) }}">Edit</a>

                <button class="btn btn-danger btn-sm deleteBtn"
                    data-id="{{ $student->id }}">
                    Delete
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $students->links() }}

<!-- Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content bg-dark text-light">
      <div class="modal-header">
        <h5>Confirm Delete</h5>
      </div>
      <div class="modal-body">
        Yakin mau hapus data ini?
      </div>
      <div class="modal-footer">
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
    const deleteButtons = document.querySelectorAll('.deleteBtn');
    const deleteForm = document.getElementById('deleteForm');

    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            deleteForm.action = `/students/${id}`;

            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        });
    });
</script>
@endsection