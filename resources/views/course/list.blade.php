
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="space-y-6">

    {{-- Page Heading --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses List</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage and view all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            + Add New Course
        </a>
    </div>

    {{-- Search and Table --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <div class="mb-5">
            <label for="course-search"
                   class="mb-2 block text-sm font-medium text-gray-700">
                Search Courses
            </label>

            <input
                type="text"
                id="course-search"
                placeholder="Search courses by name..."
                class="block w-full max-w-md rounded-lg border border-gray-300 px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <p id="course-message" class="mb-3 text-sm text-gray-500" aria-live="polite"></p>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] divide-y divide-gray-200 text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-5 py-3 font-semibold">ID</th>
                        <th class="px-5 py-3 font-semibold">Name</th>
                        <th class="px-5 py-3 font-semibold">Duration (Weeks)</th>
                        <th class="px-5 py-3 font-semibold">Fee</th>
                        <th class="px-5 py-3 font-semibold">Difficulty</th>
                        <th class="px-5 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody
                    id="course-results"
                    class="divide-y divide-gray-100 text-gray-700"
                    data-search-url="{{ route('courses.search') }}"
                    data-show-url="{{ route('courses.show', ['course' => '__ID__']) }}"
                    data-edit-url="{{ route('courses.edit', ['course' => '__ID__']) }}"
                    data-delete-url="{{ route('courses.destroy', ['course' => '__ID__']) }}"
                >
                    @forelse($courses as $course)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4">{{ $course->id }}</td>
                            <td class="px-5 py-4 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>
                            <td class="px-5 py-4">{{ $course->duration }}</td>
                            <td class="px-5 py-4">{{ $course->fee }}</td>
                            <td class="px-5 py-4">{{ $course->difficulty }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <a class="font-medium text-blue-600 hover:text-blue-800"
                                       href="{{ route('courses.show', $course) }}">View</a>

                                    <a class="font-medium text-indigo-600 hover:text-indigo-800"
                                       href="{{ route('courses.edit', $course) }}">Edit</a>

                                    <x-buttons.delete :route="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('course-search');
    const courseResults = document.getElementById('course-results');
    const courseMessage = document.getElementById('course-message');

    const searchUrl = courseResults.dataset.searchUrl;
    let debounceTimer;
    let controller;

    function createCell(value) {
        const cell = document.createElement('td');
        cell.className = 'px-5 py-4';
        cell.textContent = value ?? '';
        return cell;
    }

    function createLink(text, url) {
        const link = document.createElement('a');
        link.textContent = text;
        link.href = url;
        link.className = 'font-medium text-blue-600 hover:text-blue-800';
        return link;
    }

    function buildCourseRow(course) {
        const row = document.createElement('tr');
        row.className = 'transition hover:bg-gray-50';

        row.appendChild(createCell(course.id));
        row.appendChild(createCell(course.name));
        row.appendChild(createCell(course.duration));
        row.appendChild(createCell(course.fee));
        row.appendChild(createCell(course.difficulty));

        const actions = document.createElement('td');
        actions.className = 'px-5 py-4';

        const actionContainer = document.createElement('div');
        actionContainer.className = 'flex flex-wrap items-center gap-3';

        const showUrl = courseResults.dataset.showUrl.replace('__ID__', course.id);
        const editUrl = courseResults.dataset.editUrl.replace('__ID__', course.id);
        const deleteUrl = courseResults.dataset.deleteUrl.replace('__ID__', course.id);

        actions.appendChild(actionContainer);

        actionContainer.appendChild(createLink('View', showUrl));

        const editLink = createLink('Edit', editUrl);
        editLink.className = 'font-medium text-indigo-600 hover:text-indigo-800';
        actionContainer.appendChild(editLink);

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteUrl;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';

        const button = document.createElement('button');
        button.type = 'submit';
        button.textContent = 'Delete';
        button.className = 'rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-red-700';

        form.appendChild(csrf);
        form.appendChild(method);
        form.appendChild(button);

        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this course?')) {
                event.preventDefault();
            }
        });

        actionContainer.appendChild(form);
        row.appendChild(actions);

        return row;
    }

    async function searchCourses(search) {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        courseMessage.textContent = 'Loading courses...';

        try {
            const response = await fetch(`${searchUrl}?${params}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Unable to load courses.');
            }

            const courses = await response.json();

            courseResults.replaceChildren();

            if (courses.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 6;
                cell.className = 'px-5 py-8 text-center text-gray-500';
                cell.textContent = 'No courses found.';

                row.appendChild(cell);
                courseResults.appendChild(row);
            } else {
                courses.forEach(function (course) {
                    courseResults.appendChild(buildCourseRow(course));
                });
            }

            courseMessage.textContent = '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            courseMessage.textContent = 'Something went wrong while searching courses.';
            console.error(error);
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            searchCourses(searchInput.value.trim());
        }, 300);
    });
});
</script>

@endsection
