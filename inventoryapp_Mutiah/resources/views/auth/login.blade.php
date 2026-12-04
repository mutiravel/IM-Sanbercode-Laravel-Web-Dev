
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Inventory App</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Tabler Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

</head>

<body>

<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center bg-light">

    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-lg rounded-4">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <i class="ti ti-user-circle text-primary"
                           style="font-size: 60px;"></i>

                        <h3 class="fw-bold text-dark mt-2">
                            Welcome Back!
                        </h3>

                        <p class="text-muted">
                            Login to your account
                        </p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}"
                                   required>

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Enter your password"
                                   required>

                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                            <i class="ti ti-login me-2"></i>
                            Sign In
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted">
                            Don't have an account?
                        </span>

                        <a href="{{ route('register') }}"
                           class="text-primary fw-semibold text-decoration-none">
                            Register here
                        </a>
                    </div>

                </div>
            </div>

            <p class="text-center text-muted mt-4 small">
                © 2026 Inventory App. All rights reserved.
            </p>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
