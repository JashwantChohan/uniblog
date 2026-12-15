{{-- The posts table, used on TWO pages, so it's written only once:
     the dashboard (5 newest posts) and the Posts page (all posts, with page links).
     Each page includes it and passes its own $posts. --}}
{{-- table-scroll (uniblog.css): the rows scroll inside this box instead of the whole page.
     sticky-top on <thead>: the header row stays visible while the rows scroll under it. --}}
<div class="table-responsive table-scroll">
    <table class="table align-middle mb-0">
        <thead class="table-light small sticky-top">
            <tr>
                <th class="ps-4">Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Comments</th>
                <th>Date</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td class="ps-4 fw-bold">
                        {{-- text-truncate: one line, "..." where it doesn't fit. cell-truncate (uniblog.css) sets the width.
                             title="...": hover to see the full title in a small tooltip. --}}
                        <div class="text-truncate cell-truncate" title="{{ $post->title }}">{{ $post->title }}</div>
                    </td>
                    <td class="text-nowrap">{{ $post->user->name }}</td>
                    <td><span class="badge rounded-pill badge-soft">{{ $post->category->name }}</span></td>
                    <td>{{ $post->comments_count }}</td>
                    <td class="text-nowrap">{{ $post->created_at->format('M j, Y') }}</td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex gap-2">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-primary btn-sm">View</a>

                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete-post-{{ $post->id }}">
                                Delete
                            </button>

                            <x-delete-modal id="delete-post-{{ $post->id }}" :action="route('admin.posts.destroy', $post)" title="Delete article?">
                                Are you sure you want to delete <strong>{{ $post->title }}</strong>?
                                Its {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }} will be deleted too. This cannot be undone.
                            </x-delete-modal>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No articles yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
