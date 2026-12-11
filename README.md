# Training Institute – Week 2 (MVC refactor)

Overlay files for the Workshop 2 refactor. Copy `app/`, `database/`, `resources/` and
`routes/` into your Laravel project (the one from Week 1), overwriting existing files.

## Clean up Week 1 leftovers
If you used the Week 1 zip, delete these before running:
- `resources/views/students/` and `resources/views/courses/` (replaced by `student/` and `course/`)

## Run
```bash
php artisan migrate        # applies the "optional fields nullable" migration
php artisan optimize:clear
php artisan route:list --except-vendor
php artisan serve
```

## What changed
- Controllers: `StudentController`, `CourseController` (7 resource methods each, route model binding)
- Form Requests: Store/Update for Student and Course
- Models: Student cast + `age` accessor; Course casts
- Routes: two `Route::resource()` lines
- Views: `layouts/app`, `partials/errors`, `student/*`, `course/*`, all using named routes
