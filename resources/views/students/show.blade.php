@extends('layouts.app')

@section('content')
    <div class="col-md-12">
        <h1>Student Details</h1>
        <table class="table table-striped">
            <tbody>
                <tr>
                    <th scope="row">ID</th>
                    <td>{{ $student['id'] }}</td>
                </tr>
                <tr>
                    <th scope="row">Name</th>
                    <td>{{ $student['name'] }}</td>
                </tr>
                <tr>
                    <th scope="row">Email</th>
                    <td>{{ $student['email'] }}</td>
                </tr>
                <tr>
                    <th scope="row">Phone</th>
                    <td>{{ $student['phone'] }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
@endsection