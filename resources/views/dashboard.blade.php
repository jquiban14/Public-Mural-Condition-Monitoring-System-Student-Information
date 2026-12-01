
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard | Public Mural Monitoring</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            🎨 Public Mural Monitoring
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white">
                {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-light btn-sm">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <h2 class="fw-bold">Administrator Dashboard</h2>

        <p class="text-muted">
            Welcome to the Public Mural Condition Monitoring System.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold">System Overview</h5>

            <p class="text-muted mb-0">
                Manage public mural inspections, monitor artwork
                conditions, and generate inspection reports.
            </p>

            <hr>

            <span class="badge bg-success">
                Authentication Active
            </span>

        </div>
    </div>

</div>

</body>
</html>
