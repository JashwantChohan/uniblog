{{-- x-simple-layout: no navbar, the card centred on the page (like the design) --}}
<x-simple-layout>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <!-- Logo (a link to Home, because this page has no navbar), title and subtitle -->
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 mb-3 text-decoration-none">
                            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                            <span class="h5 mb-0 text-primary">UniBlog</span>
                        </a>
                        <h1 class="h3 mb-1">Join UniBlog</h1>
                        <p class="text-muted small mb-0">Create your account to publish articles and comment.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold small">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Alex Lin">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold small">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="you@university.edu">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold small">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Create a password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold small">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center small mb-0">
                        Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Log in</a>
                    </p>
                </div>
            </div>

            <!-- A way back to the site, since there is no navbar -->
            <p class="text-center small mt-3 mb-0">
                <a href="{{ route('home') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Back to home</a>
            </p>
        </div>
    </div>
</x-simple-layout>
