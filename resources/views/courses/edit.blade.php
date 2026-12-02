@extends('layouts.app')
@section('content')
<h1>Edit Course</h1>
<form action="{{ route('courses.update', $course) }}" method="POST">
    @csrf @method('PUT')
    @include('courses._form', ['course' => $course])
    <button class="btn">Update</button>
</form>
@endsection
