
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students List</h1>

<a href="{{ route('students.create') }}">Add New Student</a>

<br><br>

<input
    type="text"
    id="student-search"
    placeholder="Search students by name or email..."
>

<p id="student-message"></p>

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

    <tbody
        id="student-table-body"
        data-data-url="{{ route('students.data') }}"
        data-show-url="{{ route('students.show', ['student' => '__ID__']) }}"
        data-edit-url="{{ route('students.edit', ['student' => '__ID__']) }}"
        data-delete-url="{{ route('students.destroy', ['student' => '__ID__']) }}"
    >
    </tbody>
</table>

<br>

<button type="button" id="previous-page" disabled>
    Previous
</button>

<span id="page-info">Page 1</span>

<button type="button" id="next-page" disabled>
    Next
</button>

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
        cell.textContent = value ?? '';
        return cell;
    }

    function createLink(text, url) {
        const link = document.createElement('a');
        link.textContent = text;
        link.href = url;
        return link;
    }

    function buildStudentRow(student) {
        const row = document.createElement('tr');

        row.appendChild(createCell(student.id));
        row.appendChild(createCell(student.name));
        row.appendChild(createCell(student.email));
        row.appendChild(createCell(student.phone));
        row.appendChild(createCell(student.age));

        const actions = document.createElement('td');

        const showUrl = studentTableBody.dataset.showUrl.replace('__ID__', student.id);
        const editUrl = studentTableBody.dataset.editUrl.replace('__ID__', student.id);
        const deleteUrl = studentTableBody.dataset.deleteUrl.replace('__ID__', student.id);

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
            if (!confirm('Are you sure you want to delete this student?')) {
                event.preventDefault();
            }
        });

        actions.appendChild(form);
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

    // Load the first page when the page opens
    loadStudents(1);
});
</script>

@endsection
