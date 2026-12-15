<!DOCTYPE html>
<html lang="en">
<head>
    {{-- The same CSS, fonts and Bootstrap JS as the main layout --}}
    @include('partials.head')
</head>
<body class="bg-surface">

    <!-- Phone top bar: logo and menu button (d-lg-none: hidden on large screens, where the sidebar is always visible).
         sticky-top: it stays at the top of the screen while you scroll. -->
    <nav class="navbar bg-white border-bottom sticky-top d-lg-none">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                @include('partials.admin-brand')
            </div>

            {{-- data-bs-toggle="offcanvas": opens the sidebar below as a slide-in panel --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open admin menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    {{-- Large screens: sidebar on the left, page on the right. --}}
    <div class="d-lg-flex min-vh-100">

        <!-- Sidebar.
             offcanvas-lg: below large screens it's a hidden panel that slides in from the left (offcanvas-start);
             from large screens up it's a normal sidebar. So it's written only once. -->
        <aside class="admin-sidebar offcanvas-lg offcanvas-start bg-white border-end d-flex flex-column" tabindex="-1" id="adminSidebar" aria-label="Admin menu">
            <!-- Logo, Admin badge, and a close button (phones only) -->
            <div class="d-flex align-items-center gap-2 p-3 border-bottom">
                @include('partials.admin-brand')

                {{-- data-bs-dismiss="offcanvas" closes the panel. ms-auto pushes it to the right. --}}
                <button type="button" class="btn-close ms-auto d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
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

            <!-- Bottom: back to the public site, and logout.
                 The "nav" class gives these links the same padding as the menu above. -->
            <div class="nav flex-column gap-1 mt-auto p-3 border-top">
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
