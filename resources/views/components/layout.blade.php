<!DOCTYPE html>
<html lang="en">
<head>
    {{-- CSS, fonts and Bootstrap JS: shared with the admin layout --}}
    @include('partials.head')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar: appears on every page -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <!-- Logo: blue square with graduation cap + name -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-primary" href="/">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                UniBlog
            </a>

            <!-- Menu button: only shows on small screens -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>

                    <!-- Categories dropdown. $navCategories comes from the view composer in AppServiceProvider. -->
                    <li class="nav-item dropdown">
                        {{-- data-bs-toggle="dropdown": Bootstrap's JavaScript opens the list (like data-bs-toggle="modal") --}}
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu">
                            @foreach ($navCategories as $navCategory)
                                <li>
                                    {{-- Extra values in route() become the query string: /?category=3 --}}
                                    <a class="dropdown-item" href="{{ route('home', ['category' => $navCategory->id]) }}">{{ $navCategory->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    <!-- Admin link: only administrators see it -->
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Search box: works from any page, sends you to the home page with ?search=... -->
                <form method="GET" action="{{ route('home') }}" class="navbar-search me-lg-3 my-2 my-lg-0" role="search">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-surface border-end-0"><i class="bi bi-search"></i></span>
                        <input class="form-control bg-surface border-start-0" type="search" name="search" value="{{ request('search') }}" placeholder="Search article titles..." aria-label="Search article titles">
                    </div>
                </form>

                @auth
                    <!-- Logged in: show the user's picture and name, and a Logout button -->
                    <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
                        {{-- condition ? A : B means "if the condition is true use A, otherwise B".
                             The admin has no public profile, so their name opens Edit Profile (account settings). --}}
                        <a href="{{ auth()->user()->isAdmin() ? route('profile.edit') : route('profile.show', auth()->user()) }}" class="d-flex align-items-center gap-2 text-decoration-none small">
                            <x-avatar :user="auth()->user()" :size="32" />
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">Logout</button>
                        </form>
                    </div>
                @else
                    <!-- Not logged in: show Login and Register buttons -->
                    <div class="d-flex gap-2 mt-2 mt-lg-0">
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Each page's content goes here -->
    <main class="container py-4">
        <!-- Success and error messages (shown once, after an action like registering) -->
        @include('partials.flash')

        {{ $slot }}
    </main>

    <!-- Footer: appears on every page -->
    <footer class="bg-surface border-top py-3 mt-auto">
        <div class="container text-muted">
            &copy; {{ date('Y') }} UniBlog
        </div>
    </footer>
</body>
</html>
