<!DOCTYPE html>
<html lang="en">
<head>
    {{-- The same CSS, fonts and Bootstrap JS as the main layout --}}
    @include('partials.head')
</head>
<body class="bg-surface">

    {{-- Large screens: sidebar on the left, page on the right. Phones: sidebar on top. --}}
    <div class="d-lg-flex min-vh-100">

        <!-- Sidebar -->
        <aside class="admin-sidebar bg-white border-end d-flex flex-column">
            <!-- Logo and Admin badge -->
            <div class="d-flex align-items-center gap-2 p-3 border-bottom">
                <a class="navbar-brand d-flex align-items-center gap-2 text-primary" href="{{ route('admin.dashboard') }}">
                    <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    UniBlog
                </a>
                <span class="badge rounded-pill badge-soft">Admin</span>
            </div>

            <!-- Menu. request()->routeIs() checks which page we're on, so its link gets the "active" colour. -->
            <nav class="nav flex-column gap-1 p-3">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2 me-2"></i> Dashboard
                </a>

                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Users
                </a>

                <a href="{{ route('admin.posts.index') }}" class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                    <i class="bi bi-file-text me-2"></i> Posts
                </a>

                <a href="{{ route('admin.comments.index') }}" class="nav-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text me-2"></i> Comments
                </a>

                {{-- The * means "any route whose name starts with admin.categories." (the list AND the rename page) --}}
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags me-2"></i> Categories
                </a>
            </nav>

            <!-- Bottom: back to the public site, and logout -->
            <div class="mt-auto p-3 border-top">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="bi bi-box-arrow-up-right me-2"></i> View site
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link text-danger w-100 text-start">
                        <i class="bi bi-box-arrow-left me-2"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Each admin page's content goes here -->
        <main class="flex-grow-1 p-4 p-lg-5">
            @include('partials.flash')

            {{ $slot }}
        </main>
    </div>

</body>
</html>
