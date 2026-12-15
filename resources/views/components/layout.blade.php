<!DOCTYPE html>
<html lang="en">
<head>
    {{-- CSS, fonts and Bootstrap JS: shared with the admin layout --}}
    @include('partials.head')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar: appears on every page.
         Large screens: a normal navbar. Phones and tablets: the links move into a side panel
         ("offcanvas") that slides in from the left when you tap the menu button. -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <!-- Logo: blue square with graduation cap + name -->
            <a class="navbar-brand d-flex align-items-center gap-2 text-primary" href="{{ route('home') }}">
                <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                UniBlog
            </a>

            <!-- Menu button: only shows on small screens. data-bs-toggle="offcanvas" opens the side panel below. -->
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-label="Open menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- The side panel. On large screens (navbar-expand-lg) Bootstrap shows its content as the
                 normal navbar instead, so the links are written only once.
                 Its phone colours are in uniblog.css (section 9). -->
            <div class="offcanvas offcanvas-start" tabindex="-1" id="mainNavbar" aria-labelledby="mainNavbarLabel">
                <!-- Panel header: logo and close button (Bootstrap hides this header on large screens) -->
                <div class="offcanvas-header">
                    <span class="navbar-brand d-flex align-items-center gap-2" id="mainNavbarLabel">
                        <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                        UniBlog
                    </span>
                    {{-- data-bs-dismiss="offcanvas" closes the panel (like data-bs-dismiss="modal") --}}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>

                {{-- Phones: everything in one column (flex-column). Large screens: one row (flex-lg-row). --}}
                <div class="offcanvas-body d-flex flex-column flex-lg-row align-items-lg-center gap-lg-3">
                    <ul class="navbar-nav me-lg-auto">
                        <li class="nav-item">
                            {{-- d-lg-none: the icon only shows in the side panel.
                                 "active" highlights the page you're on (like the admin sidebar). --}}
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house me-2 d-lg-none"></i>Home
                            </a>
                        </li>

                        <!-- Categories dropdown. $navCategories comes from the view composer in AppServiceProvider. -->
                        <li class="nav-item dropdown">
                            {{-- data-bs-toggle="dropdown": Bootstrap's JavaScript opens the list (like data-bs-toggle="modal") --}}
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-tags me-2 d-lg-none"></i>Categories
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
                                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 d-lg-none"></i>Admin
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Search box: works from any page, sends you to the home page with ?search=...
                         d-none d-lg-block: hidden on phones and tablets (the home page has its own search bar),
                         shown again on large screens -->
                    <form method="GET" action="{{ route('home') }}" class="navbar-search d-none d-lg-block" role="search">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-surface border-end-0"><i class="bi bi-search"></i></span>
                            <input class="form-control bg-surface border-start-0" type="search" name="search" value="{{ request('search') }}" placeholder="Search article titles..." aria-label="Search article titles">
                        </div>
                    </form>

                    @auth
                        <!-- Logged in: the user's picture and name.
                             order-first: on phones it moves to the TOP of the panel, even though it comes later in the code.
                             order-lg-0: on large screens it goes back to its normal place, next to Logout. -->
                        {{-- condition ? A : B means "if the condition is true use A, otherwise B".
                             The admin has no public profile, so their name opens Edit Profile (account settings). --}}
                        <a href="{{ auth()->user()->isAdmin() ? route('profile.edit') : route('profile.show', auth()->user()) }}" class="navbar-profile order-first order-lg-0 d-flex align-items-center gap-2 text-decoration-none">
                            <x-avatar :user="auth()->user()" :size="40" />
                            <span class="lh-sm">
                                <span class="d-block small">{{ auth()->user()->name }}</span>
                                {{-- Only in the side panel --}}
                                <span class="d-block d-lg-none small fw-normal opacity-75">{{ auth()->user()->isAdmin() ? 'Administrator' : 'View profile' }}</span>
                            </span>
                        </a>

                        <!-- Logout. mt-auto: on phones it's pushed to the bottom of the panel. -->
                        <form method="POST" action="{{ route('logout') }}" class="navbar-logout mt-auto mt-lg-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-box-arrow-left me-2 d-lg-none"></i>Logout
                            </button>
                        </form>
                    @else
                        <!-- Not logged in: Login and Register buttons (at the bottom of the panel on phones) -->
                        <div class="navbar-guest d-flex gap-2 mt-auto mt-lg-0">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">Login</a>
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                        </div>
                    @endauth
                </div>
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
