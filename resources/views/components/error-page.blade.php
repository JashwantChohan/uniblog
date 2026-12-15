{{-- A themed error page, used by the files in resources/views/errors/ (403, 404 and 429).
     Use it like: <x-error-page code="404" title="Page not found">The message</x-error-page>

     It uses the simple layout (no navbar) on purpose: some errors happen before Laravel has
     loaded the visitor's session, so the navbar couldn't show who is logged in. --}}
@props(['code', 'title'])

<x-simple-layout>
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm text-center">
                <div class="card-body p-4 p-md-5">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 mb-4 text-decoration-none">
                        <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                        <span class="h5 mb-0 text-primary">UniBlog</span>
                    </a>

                    <!-- The error code (e.g. 404), a short title and the message -->
                    <p class="display-3 fw-bold text-primary mb-2">{{ $code }}</p>
                    <h1 class="h3 mb-3">{{ $title }}</h1>
                    <p class="text-muted mb-4">{{ $slot }}</p>

                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="bi bi-house me-1"></i> Back to home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-simple-layout>
