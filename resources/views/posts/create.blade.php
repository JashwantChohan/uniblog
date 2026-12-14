<x-layout>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-4">Write a New Article</h1>

                    <form method="POST" action="{{ route('posts.store') }}">
                        @csrf

                        @include('posts.partials.form')

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Publish</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>
