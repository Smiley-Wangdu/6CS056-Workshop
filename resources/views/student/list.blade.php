<x-layouts.app title="Students">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Students
        </h1>

        <p class="text-gray-500">
            Manage and view all students.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded mb-6">
        Create Student
    </a>

    <div class="mb-6">
        <label for="student-search"
               class="block text-sm font-medium text-gray-700 mb-1">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
            class="w-full max-w-md rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">

        <table class="w-full min-w-[600px] text-left text-sm">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">
                <tr>
                    <td colspan="5" class="px-4 py-3 text-gray-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

    <div id="student-pagination"
         class="flex flex-wrap items-center justify-between gap-3 mt-5">

        <button type="button" id="student-previous" disabled
                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded disabled:opacity-40 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">
            Page 1
        </span>

        <button type="button" id="student-next" disabled
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded disabled:opacity-40 disabled:cursor-not-allowed">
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
                            <td colspan="5" class="px-4 py-3 text-red-600">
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
                            <td colspan="5" class="px-4 py-3 text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map(student => `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">${student.id}</td>
                        <td class="px-4 py-3">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3">${escapeHtml(student.phone)}</td>

                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="/students/${student.id}"
                               class="text-blue-600 hover:underline mr-2">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="text-green-600 hover:underline mr-2">
                                Edit
                            </a>

                            <form action="/students/${student.id}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden" name="_token"
                                    value="${document.querySelector('meta[name=csrf-token]').content}">

                                <input type="hidden" name="_method" value="DELETE">

                                <button type="submit"
                                        class="text-red-600 hover:underline">
                                    Delete
                                </button>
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
