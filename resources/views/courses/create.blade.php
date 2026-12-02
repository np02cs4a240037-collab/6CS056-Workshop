@extends('layouts.app')
@section('content')
<h1>New Course</h1>
<form action="{{ route('courses.store') }}" method="POST">
    @csrf
    @include('courses._form')
    <button class="btn">Save</button>
</form>
@endsection
