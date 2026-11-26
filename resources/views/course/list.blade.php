
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses List</h1>

<a href="{{ route('courses.create') }}">Add New Course</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration (Weeks)</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }}</td>
                <td>{{ $course->fee }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>

                    <a href="{{ route('courses.edit', $course) }}">Edit</a>

                    <x-buttons.delete :route="route('courses.destroy', $course)" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
