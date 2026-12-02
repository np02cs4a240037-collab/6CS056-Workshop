@extends('layouts.app')
@section('content')
<h1>Courses</h1>
<a href="{{ route('courses.create') }}" class="btn">New Course</a>
<table>
    <tr><th>Title</th><th>Code</th><th>Credits</th><th>Actions</th></tr>
    @forelse ($courses as $course)
        <tr>
            <td>{{ $course->title }}</td>
            <td>{{ $course->code }}</td>
            <td>{{ $course->credits }}</td>
            <td>
                <a href="{{ route('courses.show', $course) }}" class="btn">View</a>
                <a href="{{ route('courses.edit', $course) }}" class="btn">Edit</a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No courses yet.</td></tr>
    @endforelse
</table>
{{ $courses->links() }}
@endsection
