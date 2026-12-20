
<x-layouts.app title="Students">
    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const previousButton = document.getElementById('student-previous');
            const nextButton = document.getElementById('student-next');
            const pageLabel = document.getElementById('student-page');

            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentTimer;
            let studentController = null;

            async function loadStudents(page = 1) {
                if (studentController) {
                    studentController.abort();
                }

                const requestController = new AbortController();
                studentController = requestController;

                const params = new URLSearchParams({
                    search: searchInput.value,
                    page: page
                });

                try {
                    const response = await fetch(
                        `{{ route('students.data') }}?${params}`,
                        {
                            signal: requestController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load students');
                    }

                    const data = await response.json();

                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;

                    renderStudents(data.students);
                    updatePagination();

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5">
                                Error loading students. Please try again.
                            </td>
                        </tr>
                    `;

                    console.error(error);
                }
            }

            function renderStudents(students) {
                if (students.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5">No students found.</td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map(student => `
                    <tr>
                        <td>${student.id}</td>
                        <td>${escapeHtml(student.name)}</td>
                        <td>${escapeHtml(student.email)}</td>
                        <td>${escapeHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>

                            <form action="/students/${student.id}"
                                  method="POST"
                                  style="display:inline">
                                <input type="hidden" name="_token"
                                    value="${document.querySelector('meta[name=csrf-token]').content}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `).join('');
            }

            function updatePagination() {
                previousButton.disabled = currentStudentPage <= 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;

                pageLabel.textContent =
                    `Page ${currentStudentPage} of ${lastStudentPage}`;
            }

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[char];
                });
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
                clearTimeout(studentTimer);

                studentTimer = setTimeout(function () {
                    loadStudents(1);
                }, 400);
            });

            loadStudents(1);
        });
    </script>
</x-layouts.app>
