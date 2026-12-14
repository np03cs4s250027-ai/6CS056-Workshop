
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="mx-auto max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Course Details
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            View the complete information about this course.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-6 py-5">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $course->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Course ID: {{ $course->id }}
            </p>
        </div>

        <div class="divide-y divide-gray-100">

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $course->description ?: 'No description available.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $course->fee }}
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="text-sm text-gray-900 sm:col-span-2">
                    {{ $course->difficulty }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">

            <a href="{{ route('courses.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                Edit Course
            </a>

        </div>

    </div>

</div>

@endsection
