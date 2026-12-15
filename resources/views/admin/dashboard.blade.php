<x-admin-layout>
    <h1 class="h2 mb-1">Dashboard</h1>
    <p class="text-muted mb-4">Overview of users, articles, comments and categories.</p>

    <!-- Statistics: 1 per row on phones, 2 on tablets, 4 on large screens -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
        <div class="col">
            <x-stat-card label="Total Users" :value="$totalUsers" icon="bi-people" />
        </div>
        <div class="col">
            <x-stat-card label="Total Posts" :value="$totalPosts" icon="bi-file-text" color="amber" />
        </div>
        <div class="col">
            <x-stat-card label="Total Comments" :value="$totalComments" icon="bi-chat-left-text" />
        </div>
        <div class="col">
            <x-stat-card label="Total Categories" :value="$totalCategories" icon="bi-tags" color="amber" />
        </div>
    </div>

    <!-- Recent posts -->
    <div class="card shadow-sm overflow-hidden">
        <div class="d-flex align-items-center justify-content-between p-4 border-bottom">
            <h2 class="h5 mb-0">Recent Posts</h2>
            {{-- Still a link (it opens a page), just styled like the "View" buttons in the table --}}
            <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-primary btn-sm">
                View all <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        {{-- The same table as the Posts page, with only the 5 newest posts --}}
        @include('admin.posts.table', ['posts' => $recentPosts])
    </div>
</x-admin-layout>
