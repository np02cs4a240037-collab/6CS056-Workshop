public function search(Request $request)
{
$search = trim($request->query('search', ''));
$user = $request->user();

$query = $user->role === 'admin'
? Course::query()
: $user->courses();

if ($search !== '') {
$query->where('name', 'like', '%' . $search . '%');
}

return response()->json($query->latest()->get());
}