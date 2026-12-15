<x-admin-layout>
    <h1 class="h2 mb-1">Manage Comments</h1>
    <p class="text-muted mb-4">All comments, newest first. Remove anything inappropriate.</p>

    <div class="card shadow-sm overflow-hidden">
        {{-- table-scroll + sticky-top: only the rows scroll, the header row stays (see admin/posts/table) --}}
        <div class="table-responsive table-scroll">
            <table class="table align-middle mb-0">
                <thead class="table-light small sticky-top">
                    <tr>
                        <th class="ps-4">Comment</th>
                        <th>Author</th>
                        <th>On article</th>
                        <th>Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comments as $comment)
                        <tr>
                            <td class="ps-4">
                                {{-- text-truncate: one line, "..." where it doesn't fit. cell-truncate (uniblog.css) sets the width.
                                     title="...": hover to see the full comment in a small tooltip. --}}
                                <div class="text-truncate cell-truncate" title="{{ $comment->body }}">{{ $comment->body }}</div>
                            </td>
                            <td class="text-nowrap">{{ $comment->user->name }}</td>
                            <td>
                                {{-- #comments jumps straight to the comments section of that article.
                                     d-block: a link is normally inline, but text-truncate needs a block to know its width. --}}
                                <a href="{{ route('posts.show', $comment->post) }}#comments" class="d-block text-truncate cell-truncate" title="{{ $comment->post->title }}">{{ $comment->post->title }}</a>
                            </td>
                            <td class="text-nowrap">{{ $comment->created_at->format('M j, Y') }}</td>
                            <td class="text-end pe-4">
                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete-comment-{{ $comment->id }}">
                                    Delete
                                </button>

                                <x-delete-modal id="delete-comment-{{ $comment->id }}" :action="route('admin.comments.destroy', $comment)" title="Delete comment?">
                                    Are you sure you want to delete this comment by <strong>{{ $comment->user->name }}</strong>? This cannot be undone.
                                </x-delete-modal>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No comments yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Page links, stuck to the bottom of the table. Only when there is more than one page. --}}
        @if ($comments->hasPages())
            <div class="border-top px-4 py-3">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
