@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
<h1>Edit Course</h1>

<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf
    @method('PUT')
    @include('course._form')
</form>
@endsection