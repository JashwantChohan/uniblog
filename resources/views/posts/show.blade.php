<x-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article>
                <span class="badge rounded-pill badge-soft mb-3">{{ $post->category->name }}</span>
                <h1 class="display-6 fw-bold mb-4">{{ $post->title }}</h1>

                <!-- Author, date, and the Edit/Delete buttons -->
                <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-4 border-bottom">
                    <a href="{{ route('profile.show', $post->user) }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <x-avatar :user="$post->user" :size="40" />
                        <span class="fw-bold">{{ $post->user->name }}</span>
                    </a>
                    <span class="text-muted small">{{ $post->created_at->format('M j, Y') }}</span>

                    <div class="ms-auto d-flex gap-2">
                        {{-- @can asks PostPolicy: only show the button to people who are allowed --}}
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                        @endcan

                        @can('delete', $post)
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this article? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i> Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                {{-- Double curly braces print the text SAFELY: any HTML or script a user types is shown as text, never run (protects against XSS) --}}
                <div class="post-body text-pre-line">{{ $post->body }}</div>
            </article>

            <!-- Comments (built in Phase 4) -->
            <section class="mt-5 pt-4 border-top">
                <h2 class="h4 mb-3">Comments</h2>
                <p class="text-muted">Comments are coming soon.</p>
            </section>
        </div>
    </div>
</x-layout>
