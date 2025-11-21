<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FuelTracker</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        .navbar-custom {
            background: linear-gradient(90deg, #004085, #0069d9);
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
        .nav-link:hover,
        .nav-link.active {
            color: #ffc107 !important;
            font-weight: 600;
        }
        .dropdown-menu {
            min-width: 8rem;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/seal.png') }}" alt="FuelTracker Logo" style="height: 40px;">
                <div>
                    <span class="fuel">Fuel</span><span class="tracker">Tracker</span>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                @php
                    $user = auth()->user();
                    $userRole = $user->getRoleNames()->first();
                    $currentRoute = Route::currentRouteName();
                @endphp

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if($userRole === 'motorpool')
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'motorpool_repairs') ? 'active' : '' }}" 
                               href="{{ route('motorpool_repairs.index') }}">
                               Motorpool Repairs
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ $currentRoute === 'dashboard' ? 'active' : '' }}" 
                               href="{{ route('dashboard') }}">
                               Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'fuel_trip_logs') ? 'active' : '' }}" 
                               href="{{ route('fuel_trip_logs.index') }}">
                               Fuel Trip Logs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'vehicles') ? 'active' : '' }}" 
                               href="{{ route('vehicles.index') }}">
                               Vehicles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'drivers') ? 'active' : '' }}" 
                               href="{{ route('drivers.index') }}">
                               Drivers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'purchase_orders') ? 'active' : '' }}" 
                               href="{{ route('purchase_orders.index') }}">
                               Purchase Orders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'motorpool_repairs') ? 'active' : '' }}" 
                               href="{{ route('motorpool_repairs.index') }}">
                               Motorpool Repairs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ str_starts_with($currentRoute, 'departments') ? 'active' : '' }}" 
                               href="{{ route('departments.index') }}">
                               Departments
                            </a>
                        </li>
                        @if($userRole === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ str_starts_with($currentRoute, 'users') ? 'active' : '' }}" 
                                   href="{{ route('users.index') }}">
                                   Users
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hello, {{ $user->first_name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
