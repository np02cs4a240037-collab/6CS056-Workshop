<nav class="bg-gray-900 text-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 py-3 md:flex-row md:items-center md:justify-between">
            <a href="/" class="text-lg font-bold tracking-tight">
                {{ config('app.name', 'Training Institute') }}
            </a>

            <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-2">
                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-md px-3 py-1.5 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-md px-3 py-1.5 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                        Register
                    </a>
                @endguest

                @auth
                    <a href="{{ route('courses.index') }}"
                       class="rounded-md px-3 py-1.5 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                        Courses
                    </a>
                    <a href="{{ route('students.index') }}"
                       class="rounded-md px-3 py-1.5 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                        Students
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-md px-3 py-1.5 text-sm font-medium hover:bg-gray-700">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
