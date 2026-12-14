<nav class="border-b border-gray-200 bg-white shadow-sm">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">

        <a href="{{ url('/') }}" class="text-xl font-bold text-gray-900">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4 text-sm font-medium">

            <a href="{{ url('/') }}"
               class="text-gray-700 transition hover:text-blue-600">
                Home
            </a>

            @guest
                <a href="{{ route('login') }}"
                   class="text-gray-700 transition hover:text-blue-600">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="text-gray-700 transition hover:text-blue-600">
                    Register
                </a>
            @endguest

            @auth
                <a href="{{ route('students.index') }}"
                   class="text-gray-700 transition hover:text-blue-600">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="text-gray-700 transition hover:text-blue-600">
                    Courses
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="text-red-600 transition hover:text-red-800">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
