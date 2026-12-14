{{-- One article card, used on the home page and the profile page.
     Use it like: <x-post-card :post="$post" /> --}}
@props(['post'])

<div class="card h-100 shadow-sm post-card">
    <div class="card-body d-flex flex-column p-4">
        <div class="mb-3">
            <span class="badge rounded-pill badge-soft">{{ $post->category->name }}</span>
        </div>

        <h3 class="h5 mb-2">
            {{-- stretched-link makes the whole card clickable --}}
            <a href="{{ route('posts.show', $post) }}" class="stretched-link text-reset text-decoration-none">{{ $post->title }}</a>
        </h3>

        {{-- Str::limit cuts the text to 120 characters and adds "..." --}}
        <p class="text-muted small mb-4">{{ Str::limit($post->body, 120) }}</p>

        <!-- Author and date, pushed to the bottom of the card -->
        <div class="d-flex align-items-center gap-2 mt-auto pt-3 border-top">
            <x-avatar :user="$post->user" :size="32" />
            <div class="small lh-sm">
                <div class="fw-bold">{{ $post->user->name }}</div>
                <div class="text-muted">{{ $post->created_at->format('M j, Y') }}</div>
            </div>

            {{-- Number of comments: comments_count comes from withCount('comments') in the controller --}}
            <span class="ms-auto small text-muted" title="Comments">
                <i class="bi bi-chat me-1"></i>{{ $post->comments_count }}
            </span>
        </div>
    </div>
</div>
