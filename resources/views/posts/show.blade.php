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
                            {{-- Opens the "Delete article?" pop-up below --}}
                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete-post">
                                <i class="bi bi-trash me-1"></i> Delete
                            </button>

                            <x-delete-modal id="delete-post" :action="route('posts.destroy', $post)" title="Delete article?">
                                Are you sure you want to delete <strong>{{ $post->title }}</strong>? This cannot be undone.
                            </x-delete-modal>
                        @endcan
                    </div>
                </div>

                {{-- Double curly braces print the text SAFELY: any HTML or script a user types is shown as text, never run (protects against XSS) --}}
                <div class="post-body text-pre-line">{{ $post->body }}</div>
            </article>

            <!-- Comments. id="comments" lets us jump here with /posts/5#comments -->
            <section id="comments" class="mt-5 pt-4 border-top">
                {{-- $post->comments was loaded in the controller, so count() needs no extra query --}}
                <h2 class="h4 mb-4">Comments ({{ $post->comments->count() }})</h2>

                @forelse ($post->comments as $comment)
                    <div class="bg-surface rounded-3 p-3 mb-3">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <x-avatar :user="$comment->user" :size="32" />
                            <span class="fw-bold small">{{ $comment->user->name }}</span>
                            <span class="text-muted small ms-auto">{{ $comment->created_at->format('M j, Y') }}</span>

                            {{-- CommentPolicy: only the comment's author or an admin sees this --}}
                            @can('delete', $comment)
                                <button type="button" class="btn btn-link btn-sm text-danger p-0 ms-2" data-bs-toggle="modal" data-bs-target="#delete-comment-{{ $comment->id }}" title="Delete comment" aria-label="Delete comment">
                                    <i class="bi bi-trash"></i>
                                </button>

                                <x-delete-modal id="delete-comment-{{ $comment->id }}" :action="route('comments.destroy', $comment)" title="Delete comment?">
                                    Are you sure you want to delete this comment? This cannot be undone.
                                </x-delete-modal>
                            @endcan
                        </div>

                        <p class="mb-0 text-pre-line">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-muted">No comments yet. Be the first to share your thoughts!</p>
                @endforelse

                <!-- Add a comment -->
                @auth
                    {{-- CommentPolicy::create(): normal users yes, the admin no --}}
                    @can('create', App\Models\Comment::class)
                        <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-4">
                            @csrf

                            <label for="body" class="form-label fw-bold small">Add a comment</label>
                            {{-- autofocus when there's an error: the browser jumps down to the box so you see the message --}}
                            <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="4" placeholder="Share your thoughts or ask a question..." @error('body') autofocus @enderror>{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="d-flex justify-content-end mt-3">
                                <button type="submit" class="btn btn-primary">Post Comment</button>
                            </div>
                        </form>
                    @endcan
                @else
                    <p class="mt-4 mb-0">
                        <a href="{{ route('login') }}">Log in</a> to join the discussion.
                    </p>
                @endauth
            </section>
        </div>
    </div>
</x-layout>
