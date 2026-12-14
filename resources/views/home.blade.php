<x-layout>
    <!-- Welcome banner -->
    <div class="bg-surface rounded-3 p-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold text-primary">Share knowledge. Learn together.</h1>
                <p class="lead text-muted mb-0">Explore study guides, coding walkthroughs and campus insights written by university students, for students.</p>
            </div>
            <div class="col-md-4 text-md-end">
                {{-- @unless is the opposite of @if. Admins don't write, so they don't see this button. Guests do: it sends them to Login. --}}
                @unless (auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('posts.create') }}" class="btn btn-accent btn-lg">
                        <i class="bi bi-pencil-square me-1"></i> Start Writing
                    </a>
                @endunless
            </div>
        </div>
    </div>

    <!-- Latest articles: 3 per row on desktop, 2 on tablet, 1 on mobile -->
    <h2 class="h4 mb-4">Latest articles</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($posts as $post)
            <div class="col">
                <x-post-card :post="$post" />
            </div>
        @empty
            <div class="w-100">
                <div class="text-center py-5 bg-surface rounded-3">
                    <p class="h5 mb-1">No articles yet</p>
                    <p class="text-muted mb-0">Be the first to share something with other students!</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Page links: Previous 1 2 3 Next -->
    <div class="d-flex justify-content-center mt-5">
        {{ $posts->links() }}
    </div>
</x-layout>
