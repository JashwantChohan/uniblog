<x-layout>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <!-- Logo, title and subtitle -->
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center gap-2 mb-3">
                            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                            <span class="h5 mb-0 text-primary">UniBlog</span>
                        </div>
                        <h1 class="h3 mb-1">Join UniBlog</h1>
                        <p class="text-muted small mb-0">Create your student account to publish articles and comment.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold small">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Alex Lin">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold small">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="you@university.edu">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold small">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Create a password">
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold small">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter your password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center small mb-0">
                        Already have an account? <a href="#" class="fw-bold text-decoration-none">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
