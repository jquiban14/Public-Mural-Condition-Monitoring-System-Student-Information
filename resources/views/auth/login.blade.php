
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Administrator Login | Public Mural Monitoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f3f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            max-width: 430px;
            width: 100%;
            border: none;
            border-radius: 15px;
        }

        .login-icon {
            width: 65px;
            height: 65px;
            background: #e8f0fe;
            color: #2457a6;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 15px;
        }
    </style>
</head>

<body>

<div class="container px-3">
    <div class="card login-card shadow-lg mx-auto">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <div class="login-icon">🎨</div>

                <h4 class="fw-bold">Public Mural Monitoring</h4>

                <p class="text-muted">
                    Administrator Login
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="form-check-input"
                        id="remember"
                    >

                    <label class="form-check-label" for="remember">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-2 fw-semibold">
                    Sign In
                </button>
            </form>

            <div class="text-center mt-4">
                <small class="text-muted">
                    Public Mural Condition Monitoring System
                </small>
            </div>

        </div>
    </div>
</div>

</body>
</html>
