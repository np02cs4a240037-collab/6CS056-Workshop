# Training Institute – Week 1 (Students & Courses CRUD)

These files are an overlay for a fresh Laravel 11/12 app. They are not a full Laravel install.

## Setup
```bash
composer create-project laravel/laravel training-institute
cd training-institute
```
Copy the `app/`, `database/`, `resources/` and `routes/` folders from this zip into the project
(overwrite `routes/web.php` when asked). Then configure your database in `.env`
(SQLite works out of the box) and run:

```bash
php artisan migrate
php artisan serve
```
Open http://127.0.0.1:8000 – you'll land on the Students list.

## What's included
- Migrations: `students`, `courses` (difficulty enum Easy/Medium/Hard, is_active boolean)
- Models: `Student`, `Course`
- Controllers: `StudentController`, `CourseController` (validation + full CRUD)
- Routes: `Route::resource` for both
- Blade views: layout + index / create / edit / show / shared form partial for each resource
