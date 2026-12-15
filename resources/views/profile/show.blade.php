<x-layout>
    <!-- Profile header -->
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                <x-avatar :user="$user" :size="120" />

                <div class="flex-grow-1 text-center text-md-start">
                    <h1 class="h2 mb-1">{{ $user->name }}</h1>

                    @if ($user->bio)
                        <p class="text-muted mb-2 text-pre-line">{{ $user->bio }}</p>
                    @else
                        <p class="text-muted fst-italic mb-2">{{ $user->name }} hasn't written a bio yet.</p>
                    @endif

                    <p class="small text-muted mb-0">
                        <i class="bi bi-calendar3 me-1"></i> Joined {{ $user->created_at->format('F Y') }}
                        <span class="mx-2">&middot;</span>
                        <i class="bi bi-journal-text me-1"></i> {{ $posts->count() }} {{ Str::plural('article', $posts->count()) }}
                    </p>
                </div>

                <!-- Only the owner of this profile sees the Edit button.
                     text-nowrap: keep "Edit Profile" on one line. flex-shrink-0: don't let the long bio squeeze the button. -->
                @if (auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary text-nowrap flex-shrink-0">
                        <i class="bi bi-pencil me-1"></i> Edit Profile
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- This user's articles, using the same card as the home page -->
    <h2 class="h4 mt-5 mb-4">Articles by {{ $user->name }}</h2>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse ($posts as $post)
            <div class="col">
                <x-post-card :post="$post" />
            </div>
        @empty
            <div class="w-100">
                <p class="text-muted">No articles yet.</p>
            </div>
        @endforelse
    </div>
</x-layout>
