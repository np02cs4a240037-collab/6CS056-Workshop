public function index()
{
// Only return the view – no students are loaded here
return view('students.index');
}

public function data(Request $request)
{
$search = $request->input('search', '');
$page = max(1, (int) $request->input('page', 1));
$perPage = 10;

$query = Student::query();

if ($search !== '') {
$query->where(function ($q) use ($search) {
$q->where('name', 'like', "%{$search}%")
->orWhere('email', 'like', "%{$search}%")
->orWhere('phone', 'like', "%{$search}%");
});
}

$total = $query->count();
$lastPage = (int) ceil($total / $perPage);

$students = $query
->latest()
->skip(($page - 1) * $perPage)
->take($perPage)
->get();

return response()->json([
'students' => $students,
'current_page' => $page,
'last_page' => max(1, $lastPage),
]);
}