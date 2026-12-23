public function search(Request $request)
{
$search = $request->input('search', '');

$user = $request->user();

$query = $user->is_admin
? Course::query()
: $user->courses();

if ($search !== '') {
$query->where('name', 'like', '%' . $search . '%');
}

$courses = $query->latest()->get();

return response()->json($courses);
}