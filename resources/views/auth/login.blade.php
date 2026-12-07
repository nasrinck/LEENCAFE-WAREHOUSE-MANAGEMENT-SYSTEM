<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cafe Leen | Admin Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: #e7eee4;
        }

        .login-box {
            width: 400px;
            max-width: 95%;
        }

        .login-logo {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }

        .login-logo a {
            color: #080808;
            text-decoration: none;
        }

        .login-card {
            border-top: 3px solid #661c0a;
            border-radius: 5px;
        }

        .login-box-msg {
            color: #dce6dc;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .2rem rgba(233, 237, 241, 0.15);
        }

        .btn-login {
            width: 100%;
            background: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }

        .btn-login:hover {
            background: #e0e4eb;
            color: white;
        }
    </style>

</head>

<body class="login-page bg-body-tertiary">

<div class="login-box">

    {{-- BRAND --}}

    <div class="login-logo">

        <a href="#">
            <b>Cafe</b>Leen
        </a>

    </div>


    {{-- LOGIN CARD --}}

    <div class="card login-card shadow">

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Sign in to start your warehouse session
            </p>


            {{-- SESSION STATUS --}}

            @if(session('status'))

                <div class="alert alert-success">
                    {{ session('status') }}
                </div>

            @endif


            {{-- LOGIN FORM --}}

            <form method="POST" action="{{ route('login') }}">

                @csrf


                {{-- EMAIL --}}

                <div class="input-group mb-3">

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Email Address"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>

                </div>

                @error('email')
                    <div class="text-danger small mb-3">
                        {{ $message }}
                    </div>
                @enderror


                {{-- PASSWORD --}}

                <div class="input-group mb-3">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        class="input-group-text bg-white"
                        type="button"
                        onclick="togglePassword()">

                        <i class="bi bi-eye" id="passwordIcon"></i>

                    </button>

                </div>

                @error('password')
                    <div class="text-danger small mb-3">
                        {{ $message }}
                    </div>
                @enderror


                {{-- REMEMBER ME --}}

                <div class="row mb-3">

                    <div class="col-12">

                        <div class="form-check">

                            <input
                                type="checkbox"
                                class="form-check-input"
                                id="remember_me"
                                name="remember"
                            >

                            <label class="form-check-label" for="remember_me">
                                Remember Me
                            </label>

                        </div>

                    </div>

                </div>


                {{-- LOGIN BUTTON --}}

                <div class="row">

                    <div class="col-12">

                        <button type="submit" class="btn btn-primary btn-login">

                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Sign In

                        </button>

                    </div>

                </div>


                {{-- FORGOT PASSWORD --}}

                @if(Route::has('password.request'))

                    <div class="text-center mt-3">

                        <a href="{{ route('password.request') }}"
                           class="text-decoration-none">

                            Forgot your password?

                        </a>

                    </div>

                @endif

            </form>

        </div>

    </div>


    <p class="text-center text-muted small mt-3">

        Cafe Leen Warehouse Management System

    </p>

</div>


<script>

    function togglePassword() {

        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {

            password.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');

        } else {

            password.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');

        }

    }

</script>

</body>
</html>