{{-- The admin logo and "Admin" badge.
     Used in TWO places in the admin layout (the sidebar and the phone top bar), so it's written only once. --}}
<a class="navbar-brand d-flex align-items-center gap-2 text-primary" href="{{ route('admin.dashboard') }}">
    <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
    UniBlog
</a>
<span class="badge rounded-pill badge-soft">Admin</span>
