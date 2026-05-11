<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'CXM System'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cxm-primary: #175cd3;
            --cxm-primary-dark: #123f91;
            --cxm-surface: #ffffff;
            --cxm-muted: #667085;
            --cxm-border: #e4e7ec;
            --cxm-bg: #f6f8fb;
        }

        body {
            background: var(--cxm-bg);
            color: #101828;
        }

        .app-navbar {
            background: linear-gradient(90deg, var(--cxm-primary-dark), var(--cxm-primary));
            box-shadow: 0 8px 24px rgba(16, 24, 40, .12);
        }

        .navbar-brand {
            letter-spacing: 0;
        }

        .admin-shell {
            display: grid;
            grid-template-columns: 260px minmax(0, 1fr);
            min-height: calc(100vh - 56px);
        }

        .admin-sidebar {
            background: #fff;
            border-right: 1px solid var(--cxm-border);
            padding: 1rem;
            position: sticky;
            top: 0;
            height: calc(100vh - 56px);
        }

        .sidebar-link {
            align-items: center;
            border-radius: .5rem;
            color: #344054;
            display: flex;
            font-weight: 500;
            gap: .65rem;
            padding: .75rem .85rem;
            text-decoration: none;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #eef4ff;
            color: var(--cxm-primary);
        }

        .content-panel {
            padding: 1.5rem;
        }

        .card {
            border-radius: .75rem;
        }

        .shadow-soft {
            box-shadow: 0 10px 28px rgba(16, 24, 40, .08);
        }

        .metric-card {
            border: 1px solid var(--cxm-border);
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .metric-card:hover {
            box-shadow: 0 14px 32px rgba(16, 24, 40, .1);
            transform: translateY(-2px);
        }

        .table {
            vertical-align: middle;
        }

        .page-kicker {
            color: var(--cxm-muted);
            font-size: .95rem;
        }

        @media (max-width: 991.98px) {
            .admin-shell {
                display: block;
            }

            .admin-sidebar {
                height: auto;
                position: static;
                border-right: 0;
                border-bottom: 1px solid var(--cxm-border);
            }

            .content-panel {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">CXM System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                @auth
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 {{ auth()->user()->isAdmin() ? 'd-lg-none' : '' }}">
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.feedback.index') }}">Feedback</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.tickets.index') }}">Tickets</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('feedback.index') }}">Feedback</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('tickets.index') }}">Tickets</a></li>
                        @endif
                    </ul>
                    <div class="ms-lg-auto d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 text-white">
                        <span class="small">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    @auth
        @if(auth()->user()->isAdmin())
            <div class="admin-shell">
                <aside class="admin-sidebar">
                    <div class="fw-semibold mb-3">Admin Workspace</div>
                    <nav class="d-grid gap-1">
                        <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}" href="{{ route('admin.feedback.index') }}">Feedback</a>
                        <a class="sidebar-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}" href="{{ route('admin.tickets.index') }}">Tickets</a>
                    </nav>
                </aside>
                <main class="content-panel">
                    @include('partials.alerts')
                    @yield('content')
                    {{ $slot ?? '' }}
                </main>
            </div>
        @else
            <main class="container py-4 py-lg-5">
                @include('partials.alerts')
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        @endif
    @else
        <main class="container py-4 py-lg-5">
            @include('partials.alerts')
            @yield('content')
            {{ $slot ?? '' }}
        </main>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
