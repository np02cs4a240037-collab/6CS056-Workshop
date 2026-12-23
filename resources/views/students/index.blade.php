<x-layouts.app>
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage all students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Add Student
        </a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..."
               class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-gray-100 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
        <button type="button" id="student-previous" disabled
                class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50">
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50">
            Next
        </button>
    </div>

    <script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;

    function renderStudents(data) {
        let rows = '';
        if (data.students.length === 0) {
            return `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>`;
        }
        data.students.forEach(s => {
            rows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${s.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${s.name}</td>
                    <td class="px-4 py-3">${s.email}</td>
                    <td class="px-4 py-3">${s.phone}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2 whitespace-nowrap">
                            <a href="/students/${s.id}" class="text-blue-600 hover:underline">View</a>
                            <a href="/students/${s.id}/edit" class="text-blue-600 hover:underline">Edit</a>
                        </div>
                    </td>
                </tr>`;
        });
        return rows;
    }

    function updateStudentPagination(currentPage, lastPage) {
        document.querySelector("#student-previous").disabled = currentPage === 1;
        document.querySelector("#student-next").disabled = currentPage === lastPage;
        document.querySelector("#student-page").textContent = `Page ${currentPage}`;
    }

    async function loadStudents(page = 1) {
        const search = document.querySelector("#student-search").value;
        if (studentController) studentController.abort();
        studentController = new AbortController();

        try {
            const params = new URLSearchParams({ page: page, search: search });
            const response = await fetch(`/students/data?${params.toString()}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: studentController.signal
            });
            if (!response.ok) throw new Error(`Server error: ${response.status}`);
            const data = await response.json();

            document.querySelector("#student-table-body").innerHTML = renderStudents(data);
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === "AbortError") return;
            document.querySelector("#student-table-body").innerHTML = `
                <tr><td colspan="5" class="px-4 py-6 text-center text-red-500">Failed to load students.</td></tr>`;
        }
    }

    document.addEventListener("DOMContentLoaded", () => loadStudents(1));

    document.querySelector("#student-next").addEventListener("click", function () {
        if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
    });

    document.querySelector("#student-previous").addEventListener("click", function () {
        if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
    });

    let studentSearchTimeout;
    document.querySelector("#student-search").addEventListener("input", function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
    </script>
</x-layouts.app>
