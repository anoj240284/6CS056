<nav class="bg-gray-900 px-4 py-3 text-white sm:px-6">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-semibold text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
        @guest
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                Register
            </a>

            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700">
                    Log Out
                </button>
            </form>
        @endauth
        </div>
    </div>
</nav>