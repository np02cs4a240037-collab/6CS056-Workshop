<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<div class="form-group">
    <label for="course-search">Search Courses</label>
    <input type="search" id="course-search" placeholder="Search by course name...">
</div>

<table>
    <thead>
        <!-- your existing headers -->
    </thead>
    <tbody id="course-results">
        @forelse($courses as $course)
            <!-- existing row markup -->
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        // Abort previous request if still running
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        try {
            const params = new URLSearchParams({ search });
            const response = await fetch(`/courses/search?${params}`, {
                signal: courseController.signal
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                <tr>
                    <td colspan="6">No courses found.</td>
                </tr>
            `;
                return;
            }

            courseResults.innerHTML = courses.map(course => buildTableRow(course)).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return; // intentionally cancelled
            }
            console.error('Search failed:', error);
            courseResults.innerHTML = `
            <tr>
                <td colspan="6">An error occurred while searching.</td>
            </tr>
        `;
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300); // 300 ms debounce
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
        <tr>
            <td>${course.id}</td>
            <td>${course.name}</td>
            <td>${course.duration}</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${course.difficulty}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="inline-form"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn">Delete</button>
                </form>
            </td>
        </tr>
    `;
    }
</script>