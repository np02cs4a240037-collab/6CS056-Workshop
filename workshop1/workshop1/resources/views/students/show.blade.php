@extends('layouts.app')
@section('title', $student->name)

@section('content')
<h1 class="h3 mb-3">{{ $student->name }}</h1>
<div class="card shadow-sm">
    <ul class="list-group list-group-flush">
        <li class="list-group-item"><strong>Email:</strong> {{ $student->email }}</li>
        <li class="list-group-item"><strong>Phone:</strong> {{ $student->phone }}</li>
        <li class="list-group-item"><strong>Address:</strong> {{ $student->address }}</li>
        <li class="list-group-item"><strong>Date of birth:</strong> {{ $student->date_of_birth->format('d M Y') }}</li>
        <li class="list-group-item"><strong>Created:</strong> {{ $student->created_at }}</li>
        <li class="list-group-item"><strong>Updated:</strong> {{ $student->updated_at }}</li>
    </ul>
</div>
<div class="mt-3">
    <a href="{{ route('students.edit', $student) }}" class="btn btn-secondary">Edit</a>
    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Back</a>
</div>
@endsection
