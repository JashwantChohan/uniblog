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

    <!-- Search and filter bar. A GET form: the choices appear in the URL, e.g. /?search=git&category=3 -->
    <form method="GET" action="{{ route('home') }}" class="bg-surface rounded-3 p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control" name="search" value="{{ $search }}" placeholder="Search articles by title" aria-label="Search articles by title">
                </div>
            </div>

            <div class="col-md-4">
                {{-- visually-hidden: not shown on screen, but screen readers still read it for blind users --}}
                <label for="category" class="visually-hidden">Category</label>

                {{-- The same look as the search box: an icon on the left, the dropdown filling the rest --}}
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-tags"></i></span>
                    {{-- onchange="this.form.submit()": a tiny bit of JavaScript that sends the form as soon as you pick a category --}}
                    <select class="form-select" id="category" name="category" onchange="this.form.submit()">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Hidden button, so pressing Enter in the search box always sends the form --}}
        <button type="submit" class="visually-hidden">Search</button>
    </form>

    <!-- Heading: "Latest articles", or the number of results when searching -->
    @if ($search || $categoryId)
        <div class="d-flex align-items-center gap-3 mb-4">
            {{-- total() is the number of matching posts on ALL pages, not just this one --}}
            <h2 class="h4 mb-0">{{ $posts->total() }} {{ Str::plural('article', $posts->total()) }} found</h2>
            <a href="{{ route('home') }}" class="small">Clear</a>
        </div>
    @else
        <h2 class="h4 mb-4">Latest articles</h2>
    @endif

    <!-- Article cards: 3 per row on desktop, 2 on tablet, 1 on mobile -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($posts as $post)
            <div class="col">
                <x-post-card :post="$post" />
            </div>
        @empty
            <div class="w-100">
                <div class="text-center py-5 bg-surface rounded-3">
                    @if ($search || $categoryId)
                        <p class="h5 mb-1">No articles match your search</p>
                        <p class="text-muted mb-0">Try another word or category.</p>
                    @else
                        <p class="h5 mb-1">No articles yet</p>
                        <p class="text-muted mb-0">Be the first to share something with other students!</p>
                    @endif
                </div>
            </div>
        @endforelse
    </div>

    <!-- Page links: Previous 1 2 3 Next -->
    <div class="d-flex justify-content-center mt-5">
        {{ $posts->links() }}
    </div>
</x-layout>
