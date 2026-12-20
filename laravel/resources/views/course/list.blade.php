
<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('course-search');
            const resultsBody = document.getElementById('course-results');

            let searchTimer;
            let courseController = null;

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(function () {
                    searchCourses(searchInput.value);
                }, 400);
            });

            async function searchCourses(search) {
                if (courseController) {
                    courseController.abort();
                }

                const requestController = new AbortController();
                courseController = requestController;

                const params = new URLSearchParams({
                    search: search
                });

                try {
                    const response = await fetch(
                        `{{ route('courses.search') }}?${params}`,
                        {
                            signal: requestController.signal
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Failed to load courses');
                    }

                    const courses = await response.json();

                    if (courses.length === 0) {
                        resultsBody.innerHTML = `
                            <tr>
                                <td colspan="7">No courses found.</td>
                            </tr>
                        `;
                        return;
                    }

                    resultsBody.innerHTML = courses.map(course => `
                        <tr>
                            <td>${course.id}</td>
                            <td>${escapeHtml(course.name)}</td>
                            <td>${course.duration} weeks</td>
                            <td>${Number(course.fee).toFixed(2)}</td>
                            <td>${escapeHtml(course.difficulty)}</td>
                            <td>${course.is_active ? 'Yes' : 'No'}</td>
                            <td>
                                <a href="/courses/${course.id}">View</a>
                                <a href="/courses/${course.id}/edit">Edit</a>

                                <form action="/courses/${course.id}"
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

                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    resultsBody.innerHTML = `
                        <tr>
                            <td colspan="7">Error loading courses. Please try again.</td>
                        </tr>
                    `;

                    console.error(error);
                }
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
        });
    </script>
</x-layouts.app>
