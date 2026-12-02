@extends('layouts.app')
@section('content')
<h1>Edit Student</h1>
<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf @method('PUT')
    @include('students._form', ['student' => $student])
    <button class="btn">Update</button>
</form>
@endsection
