
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students List</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->age }}</td>
                <td>
                    <a href="{{ route('students.show', $student) }}">View</a>

                    <a href="{{ route('students.edit', $student) }}">Edit</a>

                    <x-buttons.delete :route="route('students.destroy', $student)" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
