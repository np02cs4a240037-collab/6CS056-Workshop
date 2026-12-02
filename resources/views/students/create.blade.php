@extends('layouts.app')
@section('content')
<h1>New Student</h1>
<form action="{{ route('students.store') }}" method="POST">
    @csrf
    @include('students._form')
    <button class="btn">Save</button>
</form>
@endsection
