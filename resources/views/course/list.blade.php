\
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses List</h1>

<a href="{{ route('courses.create') }}">Add New Course</a>

<br><br>

<input
    type="text"
    id="course-search"
    placeholder="Search courses by name..."
>

<p id="course-message"></p>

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

    <tbody
        id="course-results"
        data-search-url="{{ route('courses.search') }}"
        data-show-url="{{ route('courses.show', ['course' => '__ID__']) }}"
        data-edit-url="{{ route('courses.edit', ['course' => '__ID__']) }}"
        data-delete-url="{{ route('courses.destroy', ['course' => '__ID__']) }}"
    >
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
        cell.textContent = value ?? '';
        return cell;
    }

    function createLink(text, url) {
        const link = document.createElement('a');
        link.textContent = text;
        link.href = url;
        return link;
    }

    function buildCourseRow(course) {
        const row = document.createElement('tr');

        row.appendChild(createCell(course.id));
        row.appendChild(createCell(course.name));
        row.appendChild(createCell(course.duration));
        row.appendChild(createCell(course.fee));
        row.appendChild(createCell(course.difficulty));

        const actions = document.createElement('td');

        const showUrl = courseResults.dataset.showUrl.replace('__ID__', course.id);
        const editUrl = courseResults.dataset.editUrl.replace('__ID__', course.id);
        const deleteUrl = courseResults.dataset.deleteUrl.replace('__ID__', course.id);

        actions.appendChild(createLink('View', showUrl));
        actions.appendChild(document.createTextNode(' '));
        actions.appendChild(createLink('Edit', editUrl));
        actions.appendChild(document.createTextNode(' '));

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

        form.appendChild(csrf);
        form.appendChild(method);
        form.appendChild(button);

        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this course?')) {
                event.preventDefault();
            }
        });

        actions.appendChild(form);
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
