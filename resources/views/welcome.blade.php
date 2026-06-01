<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Cafeteria System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --ink: #17212b;
            --muted: #627182;
            --cream: #f7f3eb;
            --leaf: #2f6f4e;
            --tomato: #c94f3d;
            --gold: #e2a93b;
        }

        * {
            letter-spacing: 0;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background: var(--cream);
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .site-shell {
            min-height: 100vh;
            background:
                linear-gradient(90deg, rgba(19, 28, 38, 0.84), rgba(19, 28, 38, 0.5) 46%, rgba(19, 28, 38, 0.2)),
                url("https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1800&q=85") center / cover no-repeat;
        }

        .navbar {
            min-height: 74px;
            background: rgba(14, 22, 30, 0.76);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .navbar-brand,
        .nav-link {
            color: #fff !important;
        }

        .navbar-brand {
            font-weight: 800;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: #1d2b34;
            background: var(--gold);
        }

        .hero {
            min-height: calc(100vh - 74px);
            display: flex;
            align-items: center;
            padding: 7rem 0 4rem;
        }

        .hero-copy {
            max-width: 680px;
            color: #fff;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.1);
            font-size: 0.92rem;
            font-weight: 700;
        }

        .hero h1 {
            margin: 1.4rem 0 1rem;
            font-size: clamp(2.65rem, 7vw, 5.7rem);
            line-height: 0.95;
            font-weight: 850;
        }

        .hero p {
            max-width: 590px;
            color: rgba(255, 255, 255, 0.88);
            font-size: clamp(1.05rem, 2.5vw, 1.35rem);
            line-height: 1.65;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-top: 2rem;
        }

        .btn-entry {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            font-weight: 800;
        }

        .btn-entry-primary {
            color: #17212b;
            background: var(--gold);
            border-color: var(--gold);
        }

        .btn-entry-primary:hover {
            color: #17212b;
            background: #f0bf54;
            border-color: #f0bf54;
        }

        .btn-entry-light {
            color: #fff;
            border-color: rgba(255, 255, 255, 0.55);
        }

        .btn-entry-light:hover {
            color: #17212b;
            background: #fff;
            border-color: #fff;
        }

        .service-strip {
            margin-top: 3rem;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1px;
            max-width: 760px;
            overflow: hidden;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .service-stat {
            padding: 1.1rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .service-stat strong {
            display: block;
            font-size: 1.45rem;
        }

        .service-stat span {
            color: rgba(255, 255, 255, 0.75);
            font-size: 0.92rem;
        }

        .quick-section {
            margin-top: -2.75rem;
            position: relative;
            z-index: 2;
        }

        .quick-card {
            height: 100%;
            border: 0;
            border-radius: 8px;
            box-shadow: 0 18px 45px rgba(23, 33, 43, 0.12);
        }

        .quick-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: #fff;
            background: var(--leaf);
        }

        .quick-card:nth-child(2) .quick-icon {
            background: var(--tomato);
        }

        .quick-card:nth-child(3) .quick-icon {
            background: #315b89;
        }

        .section-pad {
            padding: 4.5rem 0;
        }

        .menu-preview {
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 18px 45px rgba(23, 33, 43, 0.12);
        }

        .menu-preview img {
            width: 100%;
            height: 100%;
            min-height: 360px;
            object-fit: cover;
        }

        .role-list {
            display: grid;
            gap: 0.75rem;
        }

        .role-item {
            display: flex;
            gap: 0.85rem;
            align-items: flex-start;
            padding: 1rem;
            border: 1px solid #e6e0d7;
            border-radius: 8px;
            background: #fff;
        }

        .role-item i {
            color: var(--leaf);
            font-size: 1.25rem;
        }

        .role-item p {
            color: var(--muted);
        }

        @media (max-width: 991.98px) {
            .site-shell {
                background:
                    linear-gradient(180deg, rgba(19, 28, 38, 0.85), rgba(19, 28, 38, 0.62)),
                    url("https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1100&q=85") center / cover no-repeat;
            }

            .hero {
                min-height: auto;
                padding: 6rem 0 6.25rem;
            }

            .service-strip {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575.98px) {
            .navbar {
                min-height: 66px;
            }

            .hero-actions .btn-entry {
                width: 100%;
            }

            .quick-section {
                margin-top: -1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="site-shell">
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="bi bi-shop"></i></span>
                    Cafeteria System
                </a>
                <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav" aria-controls="landingNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="landingNav">
                    <div class="ms-auto d-flex flex-column flex-lg-row gap-2 py-3 py-lg-0">
                        <a href="{{ route('foods.index') }}" class="btn btn-entry btn-entry-light">
                            <i class="bi bi-grid"></i>
                            Menu
                        </a>

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-entry btn-entry-light">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-entry btn-entry-primary">
                                <i class="bi bi-person-plus"></i>
                                Create Account
                            </a>
                        @else
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-entry btn-entry-light w-100">
                                    <i class="bi bi-box-arrow-right"></i>
                                    Logout
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>

        <header class="hero">
            <div class="container">
                <div class="hero-copy">
                    <span class="eyebrow">
                        <i class="bi bi-clock-history"></i>
                        Fresh orders, faster service
                    </span>
                    <h1>Cafeteria System</h1>
                    <p>Browse meals, place orders, process payments, and keep cafeteria operations moving from one focused workspace.</p>

                    <div class="hero-actions">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-entry btn-entry-primary">
                                <i class="bi bi-person-plus"></i>
                                Start Ordering
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-entry btn-entry-light">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Staff Login
                            </a>
                        @else
                            <a href="{{ route('foods.index') }}" class="btn btn-entry btn-entry-primary">
                                <i class="bi bi-grid"></i>
                                Browse Menu
                            </a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-entry btn-entry-light">
                                    <i class="bi bi-graph-up"></i>
                                    Admin Panel
                                </a>
                            @elseif(auth()->user()->isCashier())
                                <a href="{{ route('cashier.dashboard') }}" class="btn btn-entry btn-entry-light">
                                    <i class="bi bi-cash-coin"></i>
                                    Cashier Panel
                                </a>
                            @else
                                <a href="{{ route('customer.dashboard') }}" class="btn btn-entry btn-entry-light">
                                    <i class="bi bi-bag-check"></i>
                                    My Panel
                                </a>
                            @endif
                        @endguest
                    </div>

                    <div class="service-strip">
                        <div class="service-stat">
                            <strong>Menu</strong>
                            <span>Live food browsing</span>
                        </div>
                        <div class="service-stat">
                            <strong>Orders</strong>
                            <span>Cart to receipt flow</span>
                        </div>
                        <div class="service-stat">
                            <strong>Panels</strong>
                            <span>Admin, cashier, customer</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <main>
        <section class="quick-section">
            <div class="container">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card quick-card">
                            <div class="card-body p-4">
                                <span class="quick-icon mb-3"><i class="bi bi-basket"></i></span>
                                <h2 class="h5 fw-bold">Customers</h2>
                                <p class="text-secondary mb-0">Build a cart, order meals, review receipts, and return to favorite items.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card quick-card">
                            <div class="card-body p-4">
                                <span class="quick-icon mb-3"><i class="bi bi-cash-coin"></i></span>
                                <h2 class="h5 fw-bold">Cashiers</h2>
                                <p class="text-secondary mb-0">Track pending orders, payment history, and daily sales without jumping screens.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card quick-card">
                            <div class="card-body p-4">
                                <span class="quick-icon mb-3"><i class="bi bi-clipboard-data"></i></span>
                                <h2 class="h5 fw-bold">Admins</h2>
                                <p class="text-secondary mb-0">Manage foods, stock alerts, orders, revenue, and sales performance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-pad">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="menu-preview">
                            <img src="https://images.unsplash.com/photo-1543353071-10c8ba85a904?auto=format&fit=crop&w=1100&q=85" alt="Prepared cafeteria meals served at a counter">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <p class="text-uppercase fw-bold text-success mb-2">Built for daily service</p>
                        <h2 class="display-6 fw-bold mb-3">One place for the lunch rush and the back office.</h2>
                        <div class="role-list">
                            <div class="role-item">
                                <i class="bi bi-check2-circle"></i>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Order flow stays clear</h3>
                                    <p class="mb-0">Customers move from menu to cart to payment with visible order history.</p>
                                </div>
                            </div>
                            <div class="role-item">
                                <i class="bi bi-check2-circle"></i>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Staff panels match responsibilities</h3>
                                    <p class="mb-0">Each role lands on the panel that fits their job after login.</p>
                                </div>
                            </div>
                            <div class="role-item">
                                <i class="bi bi-check2-circle"></i>
                                <div>
                                    <h3 class="h6 fw-bold mb-1">Inventory and sales stay visible</h3>
                                    <p class="mb-0">Admin dashboards surface low stock, top foods, customers, and revenue.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
