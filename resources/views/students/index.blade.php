@extends('layouts.app')

@section('content')
<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Create Student</a>

<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Phone</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <th scope="row">{{ $student['id'] }}</th>
            <td>{{ $student['name'] }}</td>
            <td>{{ $student['email'] }}</td>
            <td>{{ $student['phone'] }}</td>
            <td class="text-end">
                <a href="{{ route('students.show', $student['id']) }}" class="btn btn-sm btn-secondary">View</a>
                <a href="{{ route('students.edit', $student['id']) }}" class="btn btn-sm btn-primary">Edit</a>
                
            </td>
        </tr>
        @endforeach
    </tbody>
    {{ $students->links('pagination::bootstrap-5') }}
@endsection