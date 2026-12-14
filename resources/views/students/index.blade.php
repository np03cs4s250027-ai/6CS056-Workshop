
@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="stext-3xl font-bold tracking-tight text-gray-900">
                Students List
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                View, search and manage registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            + Add New Student
        </a>
    </div>

    <!-- Search -->
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <label for="student-search"
               class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="text"
            id="student-search"
            placeholder="Search students by name or email..."
            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
        >

        <p id="student-message" class="mt-3 text-sm text-gray-500" aria-live="polite"></p>
    </div>

    <!-- Students Table -->
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-4 font-semibold text-gray-700">ID</th>
                        <th class="px-5 py-4 font-semibold text-gray-700">Name</th>
                        <th class="px-5 py-4 font-semibold text-gray-700">Email</th>
                        <th class="px-5 py-4 font-semibold text-gray-700">Phone</th>
                        <th class="px-5 py-4 font-semibold text-gray-700">Age</th>
                        <th class="px-5 py-4 font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>

                <tbody
                    id="student-table-body"
                    class="divide-y divide-gray-100 text-gray-700"
                    data-data-url="{{ route('students.data') }}"
                    data-show-url="{{ route('students.show', ['student' => '__ID__']) }}"
                    data-edit-url="{{ route('students.edit', ['student' => '__ID__']) }}"
                    data-delete-url="{{ route('students.destroy', ['student' => '__ID__']) }}"
                >
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex flex-col gap-4 border-t border-gray-200 bg-gray-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <span id="page-info" class="text-sm font-medium text-gray-600">
                Page 1
            </span>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    id="previous-page"
                    disabled
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Previous
                </button>

                <button
                    type="button"
                    id="next-page"
                    disabled
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    Next
                </button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('student-search');
    const studentTableBody = document.getElementById('student-table-body');
    const studentMessage = document.getElementById('student-message');

    const previousButton = document.getElementById('previous-page');
    const nextButton = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');

    const dataUrl = studentTableBody.dataset.dataUrl;

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let debounceTimer;
    let studentController;

    function createCell(value) {
        const cell = document.createElement('td');
        cell.className = 'px-5 py-4 whitespace-nowrap';
        cell.textContent = value ?? '';
        return cell;
    }

    function createLink(text, url, classes) {
        const link = document.createElement('a');
        link.textContent = text;
        link.href = url;
        link.className = classes;
        return link;
    }

    function buildStudentRow(student) {
        const row = document.createElement('tr');
        row.className = 'transition hover:bg-gray-50';

        row.appendChild(createCell(student.id));
        row.appendChild(createCell(student.name));
        row.appendChild(createCell(student.email));
        row.appendChild(createCell(student.phone));
        row.appendChild(createCell(student.age));

        const actions = document.createElement('td');
        actions.className = 'px-5 py-4 whitespace-nowrap';

        const showUrl = studentTableBody.dataset.showUrl.replace('__ID__', student.id);
        const editUrl = studentTableBody.dataset.editUrl.replace('__ID__', student.id);
        const deleteUrl = studentTableBody.dataset.deleteUrl.replace('__ID__', student.id);

        const actionContainer = document.createElement('div');
        actionContainer.className = 'flex items-center gap-3';

        actionContainer.appendChild(
            createLink('View', showUrl, 'font-medium text-blue-600 hover:text-blue-800')
        );

        actionContainer.appendChild(
            createLink('Edit', editUrl, 'font-medium text-gray-700 hover:text-blue-600')
        );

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
        button.className = 'font-medium text-red-600 hover:text-red-800';

        form.appendChild(csrf);
        form.appendChild(method);
        form.appendChild(button);

        form.addEventListener('submit', function (event) {
            if (!confirm('Are you sure you want to delete this student?')) {
                event.preventDefault();
            }
        });

        actionContainer.appendChild(form);
        actions.appendChild(actionContainer);
        row.appendChild(actions);

        return row;
    }

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const params = new URLSearchParams({
            page: page,
            search: searchInput.value.trim()
        });

        studentMessage.textContent = 'Loading students...';

        try {
            const response = await fetch(`${dataUrl}?${params}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            const data = await response.json();

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            studentTableBody.replaceChildren();

            if (data.students.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 6;
                cell.className = 'px-5 py-10 text-center text-gray-500';
                cell.textContent = 'No students found.';

                row.appendChild(cell);
                studentTableBody.appendChild(row);
            } else {
                data.students.forEach(function (student) {
                    studentTableBody.appendChild(buildStudentRow(student));
                });
            }

            pageInfo.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;

            previousButton.disabled = currentStudentPage <= 1;
            nextButton.disabled = currentStudentPage >= lastStudentPage;

            studentMessage.textContent = '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            studentMessage.textContent = 'Something went wrong while loading students.';
            console.error(error);
        }
    }

    previousButton.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    nextButton.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            loadStudents(1);
        }, 300);
    });

    loadStudents(1);
});
</script>

@endsection
