<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Training Institute</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        table { border-collapse: collapse; width: 100%; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 0.5rem; text-align: left; }
        th { background: #f4f4f4; }
        .btn { display: inline-block; padding: 0.4rem 0.8rem; background: #2563eb; color: white; text-decoration: none; border-radius: 4px; margin: 0.2rem 0; }
        .btn-danger { background: #dc2626; }
        .alert { padding: 0.6rem 1rem; background: #d1fae5; margin-bottom: 1rem; }
        nav a { margin-right: 1rem; }
        div { margin: 0.4rem 0; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('courses.index') }}">Courses</a>
    </nav>
    <hr>
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif
    @yield('content')
</body>
</html>
