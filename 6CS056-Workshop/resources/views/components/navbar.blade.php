<header class="navbar">
    <div class="navbar-inner">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="brand">
            <span class="brand-badge">TI</span>
            <span>Training Institute</span>
        </a>

        <nav class="nav-links">
            @auth
                <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
                
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                   @csrf
                   <button type="submit" class="nav-logout">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endguest
        </nav>
    </div>
</header>