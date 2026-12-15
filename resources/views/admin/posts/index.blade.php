<x-admin-layout>
    <h1 class="h2 mb-1">Manage Posts</h1>
    <p class="text-muted mb-4">All articles on UniBlog. Open them, or remove anything inappropriate.</p>

    <div class="card shadow-sm overflow-hidden">
        {{-- The same table as the dashboard's Recent Posts --}}
        @include('admin.posts.table', ['posts' => $posts])
    </div>

    <!-- Page links -->
    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links() }}
    </div>
</x-admin-layout>
