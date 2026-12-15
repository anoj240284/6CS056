<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
    <table class="w-full min-w-[700px]">
        <thead class="bg-gray-50">
            <tr>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Duration</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Fee</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Difficulty</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Active</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse ($courses as $course)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                        <a href="{{ route('courses.show', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();
            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    signal: courseController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Search failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses
                    .map((course) => buildTableRow(course))
                    .join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Unable to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                    <a href="/courses/${course.id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">View</a>
                    <a href="/courses/${course.id}/edit" class="mr-3 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>