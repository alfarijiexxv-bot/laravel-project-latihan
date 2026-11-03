<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">UNPAM - Prodi SI</a>
        <ul class="navbar-nav flex-row gap-3 ms-auto">
            <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->is('project*') ? 'active fw-bold' : '' }}" href="{{ route('project.index') }}">Projects</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active fw-bold' : '' }}" href="{{ url('/about') }}">About</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active fw-bold' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
        </ul>
    </div>
</nav>