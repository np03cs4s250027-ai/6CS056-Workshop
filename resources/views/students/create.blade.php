@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

<h1>Add New Student</h1>

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    @include('students._form')
</form>

<a href="{{ route('students.index') }}">Back to Students</a>

@endsection