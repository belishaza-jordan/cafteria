<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Cafeteria System') }}</title>

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { background-color: #f8f9fa; }
            .sidebar { background-color: #343a40; height: 100vh; position: fixed; }
            .sidebar a { color: #fff; text-decoration: none; padding: 10px 15px; display: block; }
            .sidebar a:hover { background-color: #495057; }
            .main-content { margin-left: 250px; padding: 20px; }
            .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); margin-bottom: 20px; }
            .dashboard-card { padding: 20px; border-radius: 8px; }
            .btn-primary { background-color: #007bff; }
            .btn-primary:hover { background-color: #0056b3; }
            @media (max-width: 768px) { .main-content { margin-left: 0; } .sidebar { position: relative; height: auto; } }
        </style>
    </head>
    <body>
        <div class="d-flex">
            @auth
            <!-- Sidebar Navigation -->
            <nav class="sidebar" style="width: 250px;">
                <div class="p-3 border-bottom border-secondary">
                    <h5 class="text-white mb-0">
                        <i class="bi bi-shop"></i> Cafeteria
                    </h5>
                </div>
                <div class="p-3">
                    <p class="text-muted small">{{ auth()->user()->name }}</p>
                    <span class="badge bg-{{ auth()->user()->isAdmin() ? 'danger' : (auth()->user()->isCashier() ? 'warning' : 'info') }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
                <a href="{{ route('foods.index') }}" class="d-flex align-items-center {{ request()->routeIs('foods.*') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-cart3"></i> Menu
                </a>
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center {{ request()->routeIs('dashboard', 'admin.dashboard', 'cashier.dashboard', 'customer.dashboard') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('orders.index') }}" class="d-flex align-items-center {{ request()->routeIs('orders.*') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-list-check"></i> My Orders
                </a>
                <a href="{{ route('cart.index') }}" class="d-flex align-items-center {{ request()->routeIs('cart.*') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-bag"></i> Cart
                </a>
                <a href="{{ route('payments.history') }}" class="d-flex align-items-center {{ request()->routeIs('payments.history') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-receipt"></i> Payment History
                </a>
                <a href="{{ route('recommendations') }}" class="d-flex align-items-center {{ request()->routeIs('recommendations') ? 'bg-secondary' : '' }}">
                    <i class="bi bi-star"></i> Recommendations
                </a>

                @if(auth()->user()->isAdmin())
                    <hr class="border-secondary">
                    <div class="text-secondary small p-2">ADMIN</div>
                    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center {{ request()->routeIs('admin.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-graph-up"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="d-flex align-items-center">
                        <i class="bi bi-box-seam"></i> All Orders
                    </a>
                    <a href="{{ route('foods.create') }}" class="d-flex align-items-center">
                        <i class="bi bi-plus-circle"></i> Add Food
                    </a>
                @elseif(auth()->user()->isCashier())
                    <hr class="border-secondary">
                    <div class="text-secondary small p-2">CASHIER</div>
                    <a href="{{ route('cashier.dashboard') }}" class="d-flex align-items-center {{ request()->routeIs('cashier.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-cash-coin"></i> Dashboard
                    </a>
                @else
                    <hr class="border-secondary">
                    <div class="text-secondary small p-2">CUSTOMER</div>
                    <a href="{{ route('customer.dashboard') }}" class="d-flex align-items-center {{ request()->routeIs('customer.*') ? 'bg-secondary' : '' }}">
                        <i class="bi bi-bag-check"></i> Dashboard
                    </a>
                @endif

                <hr class="border-secondary">
                <a href="{{ route('profile.edit') }}" class="d-flex align-items-center">
                    <i class="bi bi-person"></i> Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-white w-100 text-start p-3" style="text-decoration: none;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </nav>

            <!-- Main Content -->
            <div class="main-content flex-grow-1">
            @endauth

            <!-- Notifications -->
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <div class="page-header mb-4">
                    {{ $header }}
                </div>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>

            @auth
            </div>
            </div>
            @endauth
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
