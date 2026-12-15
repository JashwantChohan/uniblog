<x-admin-layout>
    <h1 class="h2 mb-1">Manage Posts</h1>
    <p class="text-muted mb-4">All articles on UniBlog. Open them, or remove anything inappropriate.</p>

    <div class="card shadow-sm overflow-hidden">
        {{-- The same table as the dashboard's Recent Posts --}}
        @include('admin.posts.table', ['posts' => $posts])

        {{-- Page links, stuck to the bottom of the table. Only when there is more than one page. --}}
        @if ($posts->hasPages())
            <div class="border-top px-4 py-3">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
