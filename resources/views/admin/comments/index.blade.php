<x-admin-layout>
    <h1 class="h2 mb-1">Manage Comments</h1>
    <p class="text-muted mb-4">All comments, newest first. Remove anything inappropriate.</p>

    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light small">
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
                            {{-- Str::limit shortens long comments to 80 characters --}}
                            <td class="ps-4">{{ Str::limit($comment->body, 80) }}</td>
                            <td class="text-nowrap">{{ $comment->user->name }}</td>
                            <td>
                                {{-- #comments jumps straight to the comments section of that article --}}
                                <a href="{{ route('posts.show', $comment->post) }}#comments">{{ Str::limit($comment->post->title, 40) }}</a>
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
    </div>

    <!-- Page links -->
    <div class="d-flex justify-content-center mt-4">
        {{ $comments->links() }}
    </div>
</x-admin-layout>
