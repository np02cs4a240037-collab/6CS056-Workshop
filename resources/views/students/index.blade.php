@extends('layouts.app')
@section('content')
<h1>Students</h1>
<a href="{{ route('students.create') }}" class="btn">New Student</a>
<table>
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
    @forelse ($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="{{ route('students.show', $student) }}" class="btn">View</a>
                <a href="{{ route('students.edit', $student) }}" class="btn">Edit</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4">No students yet.</td></tr>
    @endforelse
</table>
{{ $students->links() }}
@endsection
