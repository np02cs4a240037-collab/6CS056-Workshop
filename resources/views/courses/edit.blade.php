<x-layouts.app>
    <div class="w-full max-w-2xl mx-auto">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <x-form-input label="Title" name="title" :value="$course->title" />
                <x-form-input label="Code" name="code" :value="$course->code" />
                <x-form-textarea label="Description" name="description" :value="$course->description" />
                <x-form-input label="Credits" name="credits" type="number" :value="$course->credits" />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700">
                        Update
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
