@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-bag-check"></i> My Dashboard</h2>

    <!-- Customer Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Total Orders</h6>
                    <h2 class="text-primary">{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Amount Spent</h6>
                    <h2 class="text-success">₵{{ number_format($totalSpent, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Pending Orders</h6>
                    <h2 class="text-warning">{{ $pendingOrders }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Completed Orders</h6>
                    <h2 class="text-info">{{ $completedOrders }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Orders -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list"></i> Recent Orders</h5>
                </div>
                <div class="card-body">
                    @if($recentOrders->count())
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->items->count() }} items</td>
                                    <td>₵{{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> No orders yet. Start ordering from our menu!
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('foods.index') }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-shop"></i> Browse Menu
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn btn-info w-100 mb-2">
                        <i class="bi bi-bag"></i> View Cart
                    </a>
                    <a href="{{ route('recommendations') }}" class="btn btn-warning w-100 mb-2">
                        <i class="bi bi-star"></i> Get Recommendations
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary w-100 mb-2">
                        <i class="bi bi-list-check"></i> All Orders
                    </a>
                    <a href="{{ route('payments.history') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-receipt"></i> Payment History
                    </a>
                </div>
            </div>

            <!-- Favorite Foods (Top 3 Ordered) -->
            <div class="card mt-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-heart"></i> Your Favorites</h5>
                </div>
                <div class="card-body">
                    @if($favoriteItems->count())
                        @foreach($favoriteItems as $item)
                        <div class="mb-3 pb-3 border-bottom">
                            <strong>{{ $item->name }}</strong><br>
                            <small class="text-muted">Ordered {{ $item->order_count }} times</small><br>
                            <span class="badge bg-primary">₵{{ number_format($item->price, 2) }}</span>
                        </div>
                        @endforeach
                    @else
                    <p class="text-muted">No orders yet. Your favorites will appear here!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dashboard-card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection
