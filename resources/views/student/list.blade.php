<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white">
    <table class="w-full min-w-[600px]">
        <thead class="bg-gray-50">
            <tr>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">ID</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Name</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Email</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Phone</th>
                <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>
    </div>

    <div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3">
        <button type="button" id="student-previous" disabled class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" disabled class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                        <a href="/students/${student.id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/students/${student.id}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({
                search,
                page: String(page),
            });

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Unable to load students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>