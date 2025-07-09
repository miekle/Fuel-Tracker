<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>FuelTracker System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .navbar-custom {
            background-color: #0056b3;
        }
        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
        }
        .navbar-brand .fuel {
            color: #ffffff;
        }
        .navbar-brand .tracker {
            color: #ffc107;
        }
        .nav-link {
            transition: color 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #ffc107 !important;
            font-weight: 600;
        }
        .dropdown-menu {
            min-width: 8rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <span class="fuel">Fuel</span><span class="tracker">Tracker</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                {{-- Temporarily show all nav items as if logged in as super admin --}}
                @php
                    $userRole = 'admin'; // Simulate a super admin role
                    $userName = 'Super Admin';
                    $currentRoute = Route::currentRouteName();
                @endphp

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ $currentRoute === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ str_starts_with($currentRoute, 'vehicles') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">Vehicles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ str_starts_with($currentRoute, 'drivers') ? 'active' : '' }}" href="{{ route('drivers.index') }}">Drivers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ str_starts_with($currentRoute, 'trip-logs') ? 'active' : '' }}" href="{{ route('trip-logs.index') }}">Trip Logs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ str_starts_with($currentRoute, 'fuel-logs') ? 'active' : '' }}" href="{{ route('fuel-logs.index') }}">Fuel Logs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ str_starts_with($currentRoute, 'departments') ? 'active' : '' }}" href="{{ route('departments.index') }}">Departments</a>
                    </li>
                    @if ($userRole === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'users') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a>
                        </li>
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hello, {{ $userName }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item text-danger" href="#">Logout (Disabled)</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
