
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Student Details
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                View the complete information of this student.
            </p>
        </div>

        <a href="{{ route('students.edit', $student) }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Edit Student
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">
                Personal Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Student ID: #{{ $student->id }}
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Full Name</p>
                <p class="text-sm font-semibold text-gray-900 sm:col-span-2">
                    {{ $student->name }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Email Address</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->email }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Phone Number</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->phone }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->address }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y') : 'Not available' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-5 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>
    </div>

    <div>
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center text-sm font-medium text-gray-600 transition hover:text-blue-600">
            &larr; Back to Students
        </a>
    </div>

</div>
@endsection
