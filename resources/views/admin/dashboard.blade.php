@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4"><i class="bi bi-graph-up"></i> Admin Dashboard</h1>

    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title text-uppercase mb-2">Total Orders</h6>
                    <h2 class="mb-0">{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title text-uppercase mb-2">Total Revenue</h6>
                    <h2 class="mb-0">₵{{ number_format($totalRevenue, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title text-uppercase mb-2">Total Customers</h6>
                    <h2 class="mb-0">{{ $totalCustomers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card dashboard-card bg-warning text-dark">
                <div class="card-body">
                    <h6 class="card-title text-uppercase mb-2">Total Foods</h6>
                    <h2 class="mb-0">{{ $totalFoods }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sales Over Last 7 Days</h5>
                </div>
                <div class="card-body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Top Selling Foods</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse($topFoods as $food)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">{{ $food->name }}</h6>
                                <small class="text-muted">{{ $food->total_quantity }} units sold</small>
                            </div>
                            <span class="badge bg-primary">{{ $food->total_orders }} orders</span>
                        </div>
                        @empty
                        <p class="text-muted">No sales data yet</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    @if($lowStockFoods->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Low Stock Alerts</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Food Name</th>
                                    <th>Current Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowStockFoods as $food)
                                <tr>
                                    <td>{{ $food->name }}</td>
                                    <td><span class="badge bg-danger">{{ $food->quantity }}</span></td>
                                    <td>
                                        <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Update Stock
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Orders -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Orders</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Display recent orders -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($salesData);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(salesData),
            datasets: [{
                label: 'Daily Sales',
                data: Object.values(salesData),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
