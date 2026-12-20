
<nav class="bg-gray-800 text-white px-4 py-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-col gap-3 md:flex-row md:items-center md:gap-6">

            @guest
                <a href="{{ url('/register') }}"
                   class="hover:text-blue-300">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-blue-300">
                    Login
                </a>
            @endguest

            @auth
                <span class="text-gray-200">
                    Welcome, {{ auth()->user()->name }}
                    ({{ ucfirst(auth()->user()->role) }})
                </span>

                <a href="{{ route('students.index') }}"
                   class="hover:text-blue-300 {{ request()->routeIs('students.*') ? 'text-blue-300 font-semibold' : '' }}">
                    Students
                </a>

                <a href="{{ route('courses.index') }}"
                   class="hover:text-blue-300 {{ request()->routeIs('courses.*') ? 'text-blue-300 font-semibold' : '' }}">
                    Courses
                </a>

                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
