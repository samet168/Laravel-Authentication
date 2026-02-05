<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #43cea2, #185a9d);
        }

        .register-card {
            animation: slideFade 0.8s ease forwards;
            opacity: 0;
            transform: translateY(40px);
        }

        @keyframes slideFade {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control:focus {
            border-color: #185a9d;
            box-shadow: 0 0 0 0.2rem rgba(24, 90, 157, 0.25);
        }

        .btn-success {
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow register-card">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Register</h3>

                        <form action="{{ route('auth.processRegister') }}" method="POST">
                            @csrf
                            <!-- Name -->
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" placeholder="Enter name"  name="name" @error('name')
                                    is-invalid
                                @enderror>
                                @error('name')
                                    <p class="text-danger">{{ $message }}</p>

                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" placeholder="Enter email"  name="email" @error('email')
                                    is-invalid
                                @enderror>
                                @error('email')
                                    <p class="text-danger">{{ $message }}</p>

                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" placeholder="Enter password"  name="password" @error('password')
                                    is-invalid
                                @enderror>
                                @error('password')
                                    <p class="text-danger">{{ $message }}</p>

                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" placeholder="Confirm password"  name="confirm_password" @error('confirm_password')
                                    is-invalid
                                @enderror>
                                @error('confirm_password')
                                    <p class="text-danger">{{ $message }}</p>

                                @enderror
                            </div>

                            <!-- Button -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">
                                    Register
                                </button>
                            </div>
                        </form>

                        <p class="text-center mt-3">
                            Already have an account? <a href="{{ route('auth.login') }}">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
