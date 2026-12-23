<x-layouts.app>
    <div class="w-full max-w-md mx-auto">
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <x-form-input label="Name" name="name" />
                <x-form-input label="Email" name="email" type="email" />
                <x-form-input label="Password" name="password" type="password" />
                <x-form-input label="Confirm Password" name="password_confirmation" type="password" />

                <button type="submit"
                        class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Register
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a>
            </p>
        </div>
    </div>
</x-layouts.app>
