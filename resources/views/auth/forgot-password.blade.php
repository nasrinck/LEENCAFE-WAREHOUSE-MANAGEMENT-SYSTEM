<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password - Cafe Leen</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-page bg-body-tertiary">

<div class="login-box">

    <div class="login-logo">
        <span class="cafe-leen-brand" style="color: #0f0f0f;">
            Cafe Leen
        </span>
    </div>

    <div class="card card-outline card-danger">

        <div class="card-body login-card-body">

            <h4 class="text-center mb-3">Forgot Password?</h4>

            <p class="text-muted text-center">
                Enter your registered email address.
                We will send you a password reset link.
            </p>

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                        autofocus
                    >

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-danger w-100">
                    Send Password Reset Link
                </button>

            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" style="color:#ed1c24;">
                    Back to Login
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>