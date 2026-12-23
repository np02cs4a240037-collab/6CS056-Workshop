<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
        <p class="mt-1 text-sm text-gray-500">Student details</p>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</p>
            </div>
        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit
            </a>
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Back
            </a>
        </div>
    </div>
</x-layouts.app>
