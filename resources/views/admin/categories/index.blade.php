<x-admin-layout>
    <h1 class="h2 mb-1">Manage Categories</h1>
    <p class="text-muted mb-4">Add, rename, or remove article categories across UniBlog.</p>

    <!-- Add a category -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <label for="name" class="form-label fw-bold small">Category name</label>
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <div class="flex-grow-1">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., Campus Events">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary text-nowrap">
                            <i class="bi bi-plus-lg me-1"></i> Add Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- All categories -->
    <div class="card shadow-sm overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Number of Posts</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $category->name }}</td>

                            {{-- posts_count comes from withCount('posts') in the controller --}}
                            <td>{{ $category->posts_count }}</td>

                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary btn-sm">Edit</a>

                                    {{-- Opens the pop-up below. Each category has its own id, e.g. delete-category-3 --}}
                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete-category-{{ $category->id }}">
                                        Delete
                                    </button>

                                    <x-delete-modal id="delete-category-{{ $category->id }}" :action="route('admin.categories.destroy', $category)" title="Delete category?">
                                        Are you sure you want to delete <strong>{{ $category->name }}</strong>? This cannot be undone.
                                    </x-delete-modal>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">No categories yet. Add the first one above.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
