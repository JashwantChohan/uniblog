<x-admin-layout>
    <h1 class="h2 mb-1">Manage Users</h1>
    <p class="text-muted mb-4">Everyone with a UniBlog account (the admin account isn't listed).</p>

    <div class="card shadow-sm overflow-hidden">
        {{-- table-scroll + sticky-top: only the rows scroll, the header row stays (see admin/posts/table) --}}
        <div class="table-responsive table-scroll">
            <table class="table align-middle mb-0">
                <thead class="table-light small sticky-top">
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Articles</th>
                        <th>Comments</th>
                        <th>Joined</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2">
                                    <x-avatar :user="$user" :size="32" />
                                    <span class="fw-bold text-nowrap">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>

                            {{-- posts_count and comments_count come from withCount() in the controller --}}
                            <td>{{ $user->posts_count }}</td>
                            <td>{{ $user->comments_count }}</td>

                            <td class="text-nowrap">{{ $user->created_at->format('M j, Y') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('profile.show', $user) }}" class="btn btn-outline-primary btn-sm text-nowrap">View profile</a>

                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete-user-{{ $user->id }}">
                                        Delete
                                    </button>

                                    <x-delete-modal id="delete-user-{{ $user->id }}" :action="route('admin.users.destroy', $user)" title="Delete user?">
                                        Are you sure you want to delete <strong>{{ $user->name }}</strong>?
                                        This also deletes their {{ $user->posts_count }} {{ Str::plural('article', $user->posts_count) }}
                                        (with all comments on them) and their {{ $user->comments_count }} {{ Str::plural('comment', $user->comments_count) }}.
                                        This cannot be undone.
                                    </x-delete-modal>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No users yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Page links, stuck to the bottom of the table. Only when there is more than one page. --}}
        @if ($users->hasPages())
            <div class="border-top px-4 py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
