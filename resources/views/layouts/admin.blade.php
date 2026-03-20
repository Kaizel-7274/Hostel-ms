<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hostel Management System') — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --text-color: #2c3e50;
            --border-color: #ecf0f1;
            --light-bg: #f8f9fa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
        }

        .admin-wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary-color);
            color: white;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .sidebar-header i {
            font-size: 1.8rem;
            color: var(--secondary-color);
        }

        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
        }

        .sidebar-menu-item {
            margin: 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            font-size: 0.95rem;
        }

        .sidebar-menu-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--secondary-color);
            padding-left: 1.8rem;
        }

        .sidebar-menu-link.active {
            background-color: var(--secondary-color);
            color: white;
            border-left-color: white;
        }

        .sidebar-menu-link i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar-submenu {
            list-style: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background-color: rgba(0, 0, 0, 0.2);
        }

        .sidebar-menu-item.open .sidebar-submenu {
            max-height: 500px;
        }

        .sidebar-submenu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.6rem 1.5rem 0.6rem 3.5rem;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .sidebar-submenu-link:hover {
            color: white;
            padding-left: 3.8rem;
        }

        .sidebar-submenu-link.active {
            color: var(--secondary-color);
            font-weight: 500;
        }

        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-breadcrumb {
            font-size: 0.95rem;
            color: var(--text-color);
        }

        .navbar-breadcrumb span {
            color: var(--secondary-color);
            font-weight: 500;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-dropdown {
            position: relative;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: none;
            border: none;
            color: var(--text-color);
            cursor: pointer;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .user-dropdown-toggle:hover {
            color: var(--secondary-color);
        }

        .user-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            min-width: 200px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: none;
            z-index: 1001;
            margin-top: 0.5rem;
        }

        .user-dropdown.active .user-dropdown-menu {
            display: block;
        }

        .user-dropdown-item {
            display: block;
            padding: 0.75rem 1.5rem;
            color: var(--text-color);
            text-decoration: none;
            background: none;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.3s ease;
        }

        .user-dropdown-item:hover {
            background-color: var(--light-bg);
        }

        .user-dropdown-item.logout {
            color: var(--accent-color);
            border-top: 1px solid var(--border-color);
        }

        .content {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
        }

        .alert {
            border-radius: 0.5rem;
            border: none;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            :root {
                --sidebar-width: 0;
            }

            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.active {
                transform: translateX(0);
                width: 100vw;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-building"></i>
            <span>Hostel Admin</span>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-users"></i>
                    <span>Students</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.students.index') }}" class="sidebar-submenu-link">All Students</a></li>
                    <li><a href="{{ route('admin.students.create') }}" class="sidebar-submenu-link">Add Student</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-door-open"></i>
                    <span>Rooms</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.rooms.index') }}" class="sidebar-submenu-link">All Rooms</a></li>
                    <li><a href="{{ route('admin.rooms.create') }}" class="sidebar-submenu-link">Add Room</a></li>
                    <li><a href="{{ route('admin.rooms.available') }}" class="sidebar-submenu-link">Available Rooms</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-calendar-check"></i>
                    <span>Bookings</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.bookings.index') }}" class="sidebar-submenu-link">All Bookings</a></li>
                    <li><a href="{{ route('admin.bookings.create') }}" class="sidebar-submenu-link">New Booking</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Payments</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.payments.index') }}" class="sidebar-submenu-link">All Payments</a></li>
                    <li><a href="{{ route('admin.payments.pending') }}" class="sidebar-submenu-link">Pending</a></li>
                    <li><a href="{{ route('admin.payments.overdue') }}" class="sidebar-submenu-link">Overdue</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-tools"></i>
                    <span>Maintenance</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.maintenance.index') }}" class="sidebar-submenu-link">All Requests</a></li>
                    <li><a href="{{ route('admin.maintenance.pending') }}" class="sidebar-submenu-link">Pending</a></li>
                    <li><a href="{{ route('admin.maintenance.in_progress') }}" class="sidebar-submenu-link">In Progress</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-bullhorn"></i>
                    <span>Notices</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.notices.index') }}" class="sidebar-submenu-link">All Notices</a></li>
                    <li><a href="{{ route('admin.notices.create') }}" class="sidebar-submenu-link">New Notice</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-comment-dots"></i>
                    <span>Complaints</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.complaints.index') }}" class="sidebar-submenu-link">All Complaints</a></li>
                    <li><a href="{{ route('admin.complaints.pending') }}" class="sidebar-submenu-link">Pending</a></li>
                </ul>
            </li>

            <li class="sidebar-menu-item" data-toggle="submenu">
                <a href="#" class="sidebar-menu-link">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                    <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem;"></i>
                </a>
                <ul class="sidebar-submenu">
                    <li><a href="{{ route('admin.reports.occupancy') }}" class="sidebar-submenu-link">Occupancy</a></li>
                    <li><a href="{{ route('admin.reports.payments') }}" class="sidebar-submenu-link">Payments</a></li>
                </ul>
            </li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="top-navbar">
            <div class="navbar-breadcrumb">
                <span><i class="fas fa-home"></i> @yield('title', 'Dashboard')</span>
            </div>
            <div class="navbar-user">
                <div class="user-dropdown" id="userDropdown">
                    <button class="user-dropdown-toggle">
                        <i class="fas fa-user-circle"></i>
                        {{ Auth::user()->name }}
                        <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
                    </button>
                    <div class="user-dropdown-menu">
                        <a href="#" class="user-dropdown-item">
                            <i class="fas fa-user"></i> Profile
                        </a>
                        <a href="#" class="user-dropdown-item">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        <form action="{{ route('logout') }}" method="POST" style="display: contents;">
                            @csrf
                            <button type="submit" class="user-dropdown-item logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <div class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul class="mb-0" style="margin-left: 1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-toggle="submenu"]').forEach(item => {
        item.querySelector('.sidebar-menu-link').addEventListener('click', (e) => {
            e.preventDefault();
            item.classList.toggle('open');
        });
    });

    document.getElementById('userDropdown').querySelector('.user-dropdown-toggle').addEventListener('click', () => {
        document.getElementById('userDropdown').classList.toggle('active');
    });

    document.addEventListener('click', (e) => {
        if (!document.getElementById('userDropdown').contains(e.target)) {
            document.getElementById('userDropdown').classList.remove('active');
        }
    });
</script>
@stack('scripts')
</body>
</html>