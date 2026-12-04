
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Inventory App</title>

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

                    {{-- Header --}}
                    <div class="text-center mb-4">

                        <i class="ti ti-user-plus text-primary"
                           style="font-size: 60px;"></i>

                        <h3 class="fw-bold text-dark mt-2">
                            Create Account
                        </h3>

                        <p class="text-muted">
                            Register to join SanberBook
                        </p>

                    </div>

                    {{-- Register Form --}}
                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        {{-- Name --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Full Name
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror"
                                   placeholder="Enter your name"
                                   value="{{ old('name') }}"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror"
                                   placeholder="Create a password"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Confirm Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control form-control-lg rounded-3"
                                   placeholder="Confirm your password"
                                   required>
                        </div>

                        {{-- Register Button --}}
                        <button type="submit"
                                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">

                            <i class="ti ti-user-plus me-2"></i>
                            Create Account

                        </button>

                    </form>

                    {{-- Login Link --}}
                    <div class="text-center mt-4">

                        <span class="text-muted">
                            Already have an account?
                        </span>

                        <a href="{{ route('login') }}"
                           class="text-primary fw-semibold text-decoration-none">
                            Login here
                        </a>

                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <p class="text-center text-muted mt-4 small">
                © 2026 Inventory App. All rights reserved.
            </p>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
