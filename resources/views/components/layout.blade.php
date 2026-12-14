<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- Google Fonts: Wix Madefor Display (headings) and Lato (text) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- UniBlog theme: must come LAST so it overrides Bootstrap -->
    <link rel="stylesheet" href="{{ asset('css/uniblog.css') }}">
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

                    <!-- Admin link: only administrators see it -->
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                            </li>
                        @endif
                    @endauth
                </ul>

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
        <!-- Success message (shown once, after an action like registering) -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer: appears on every page -->
    <footer class="bg-surface border-top py-3 mt-auto">
        <div class="container text-muted">
            &copy; {{ date('Y') }} UniBlog
        </div>
    </footer>

    <!-- Bootstrap JavaScript (needed for the mobile menu button) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
