@extends('layouts.app')
@section('content')
<h1>{{ $course->title }}</h1>
<p><strong>Code:</strong> {{ $course->code }}</p>
<p><strong>Description:</strong> {{ $course->description }}</p>
<p><strong>Credits:</strong> {{ $course->credits }}</p>
<a href="{{ route('courses.index') }}" class="btn">Back</a>
@endsection
