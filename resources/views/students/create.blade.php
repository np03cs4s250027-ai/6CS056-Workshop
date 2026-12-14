
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
            Add New Student
        </h1>
        <p class="mt-2 text-sm text-gray-600">
            Enter the student's details below to add them to the system.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            @include('students._form')

        </form>

    </div>

    <div class="mt-6">
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center text-sm font-medium text-gray-600 transition hover:text-blue-600">
            &larr; Back to Students
        </a>
    </div>

</div>
@endsection
