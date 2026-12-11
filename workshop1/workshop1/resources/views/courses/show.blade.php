@extends('layouts.app')
@section('title', $course->name)

@section('content')
<h1 class="h3 mb-3">{{ $course->name }}</h1>
<div class="card shadow-sm">
    <ul class="list-group list-group-flush">
        <li class="list-group-item"><strong>Description:</strong> {{ $course->description }}</li>
        <li class="list-group-item"><strong>Duration:</strong> {{ $course->duration }} weeks</li>
        <li class="list-group-item"><strong>Fee:</strong> {{ number_format($course->fee, 2) }}</li>
        <li class="list-group-item"><strong>Difficulty:</strong> {{ $course->difficulty }}</li>
        <li class="list-group-item"><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</li>
        <li class="list-group-item"><strong>Created:</strong> {{ $course->created_at }}</li>
        <li class="list-group-item"><strong>Updated:</strong> {{ $course->updated_at }}</li>
    </ul>
</div>
<div class="mt-3">
    <a href="{{ route('courses.edit', $course) }}" class="btn btn-secondary">Edit</a>
    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Back</a>
</div>
@endsection
