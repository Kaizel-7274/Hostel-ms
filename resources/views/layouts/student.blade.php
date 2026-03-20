<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hostel Management System') — Student Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --nav-bg: #0f2027;
            --nav-accent: #0d9488;
            --nav-text: rgba(255,255,255,0.85);
            --nav-active: #ffffff;
            --body-bg: #f1f5f9;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--body-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }

        .sp-navbar {
            background: linear-gradient(135deg, #0f2027 0%, #203a43 60%, #2c5364 100%);
            padding: 0 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .sp-navbar .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 0;
        }

        .sp-navbar .navbar-brand i {
            color: var(--nav-accent);
            font-size: 1.2rem;
        }

        .sp-navbar .nav-link {
            color: var(--nav-text) !important;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.85rem 0.85rem !important;
            transition: all 0.2s;
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .sp-navbar .nav-link:hover {
            color: white !important;
            border-bottom-color: var(--nav-accent);
        }

        .sp-navbar .nav-link.active {
            color: white !important;
            border-bottom-color: var(--nav-accent);
        }

        .sp-navbar .nav-link i {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .sp-navbar .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
            padding: 0.35rem 0.65rem;
        }

        .sp-navbar .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255%2C255%2C255%2C0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .sp-navbar .dropdown-menu {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 0.6rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            min-width: 180px;
            margin-top: 0.35rem;
            padding: 0.4rem;
        }

        .sp-navbar .dropdown-item {
            color: rgba(255,255,255,0.8);
            font-size: 0.875rem;
            border-radius: 0.4rem;
            padding: 0.55rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.15s;
        }

        .sp-navbar .dropdown-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .sp-navbar .dropdown-item.text-danger {
            color: #fca5a5 !important;
        }

        .sp-navbar .dropdown-item.text-danger:hover {
            background: rgba(239,68,68,0.15);
            color: #f87171 !important;
        }

        .sp-navbar .dropdown-divider {
            border-color: rgba(255,255,255,0.1);
            margin: 0.3rem 0;
        }

        .sp-navbar .dropdown-toggle::after {
            opacity: 0.6;
        }

        .user-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255,255,255,0.85) !important;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--nav-accent);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sp-main {
            padding: 2rem 1.5rem;
            min-height: calc(100vh - 56px);
        }

        .alert {
            border: none;
            border-radius: 0.6rem;
            font-size: 0.875rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        @media (max-width: 991px) {
            .sp-navbar .nav-link {
                border-bottom: none;
                border-left: 3px solid transparent;
                padding: 0.6rem 1rem !important;
            }
            .sp-navbar .nav-link:hover,
            .sp-navbar .nav-link.active {
                border-bottom: none;
                border-left-color: var(--nav-accent);
                background: rgba(255,255,255,0.05);
                border-radius: 0.4rem;
            }
            .sp-navbar .navbar-collapse {
                padding: 0.5rem 0 1rem;
            }
            .sp-navbar .dropdown-menu {
                background: rgba(255,255,255,0.05);
                border: none;
                box-shadow: none;
            }
            .sp-main {
                padding: 1.25rem 1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sp-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('student.dashboard') }}">
            <i class="fas fa-building"></i>
            Student Portal
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#spNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="spNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student/dashboard') ? 'active' : '' }}"
                       href="{{ route('student.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student/bookings*') ? 'active' : '' }}"
                       href="{{ route('student.bookings') }}">
                        <i class="fas fa-calendar-check"></i> My Bookings
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student/payments*') ? 'active' : '' }}"
                       href="{{ route('student.payments') }}">
                        <i class="fas fa-money-bill-wave"></i> Payments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student/maintenance*') ? 'active' : '' }}"
                       href="{{ route('student.maintenance') }}">
                        <i class="fas fa-tools"></i> Maintenance
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('student/complaints*') ? 'active' : '' }}"
                       href="{{ route('student.complaints') }}">
                        <i class="fas fa-comment-dots"></i> Complaints
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('notices*') ? 'active' : '' }}"
                       href="{{ route('notices.public') }}">
                        <i class="fas fa-bullhorn"></i> Notices
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle user-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="sp-main">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>