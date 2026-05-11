<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'CXM System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">CXM System</a>
            <div class="ms-auto">
                @auth
                    <a class="btn btn-light btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold">Customer Experience Management System</h1>
                <p class="lead text-muted">Collect feedback, manage support tickets, and demonstrate Laravel syllabus concepts in a simple academic project.</p>
                <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Get Started</a>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h5">About this website</h2>
                        <p class="mb-3 text-muted">This system helps businesses collect customer feedback, track support requests, and manage service issues from one place.</p>
                        <ul class="mb-0">
                            <li>Submit product feedback and rate customer experience</li>
                            <li>Open, view, and reopen support tickets</li>
                            <li>Separate customer and admin access levels</li>
                            <li>Built with Laravel for fast CRM workflows</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
