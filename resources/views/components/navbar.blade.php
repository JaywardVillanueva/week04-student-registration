<nav>
    <a href="{{ route('students.index') }}" class="logo">
        <span class="logo-badge">IT</span>
        <span class="logo-text">College of <span>Information Technology</span></span>
    </a>
    <div class="navlinks">
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">All Students</a>
        <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">Register</a>
    </div>
</nav>