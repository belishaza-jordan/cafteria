@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-cash-coin"></i> Cashier Dashboard</h2>

    <!-- Cashier Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Total Payments</h6>
                    <h2 class="text-success">₵{{ number_format($totalPayments, 2) }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card dashboard-card bg-light">
                <div class="card-body">
                    <h6 class="text-muted">Today's Sales</h6>
                    <h2 class="text-primary">₵{{ number_format($todaySales, 2) }}</h2>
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
                    <h6 class="text-muted">Payment Methods</h6>
                    <h2 class="text-info">{{ $paymentMethods }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pending Orders to Process -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split"></i> Pending Orders</h5>
                </div>
                <div class="card-body">
                    @if($pendingOrders > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ordersToProcess as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ $order->items->count() }} items</td>
                                    <td>₵{{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        @if($order->payment)
                                            <span class="badge bg-success">{{ ucfirst($order->payment->payment_method) }}</span>
                                        @else
                                            <span class="badge bg-secondary">Unpaid</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at->diffForHumans() }}</td>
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
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i> No pending orders! All caught up!
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('orders.index') }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-list-check"></i> View All Orders
                    </a>
                    <a href="{{ route('payments.history') }}" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-receipt"></i> Payment History
                    </a>
                    <a href="{{ route('foods.index') }}" class="btn btn-info w-100 mb-2">
                        <i class="bi bi-shop"></i> Browse Menu
                    </a>
                </div>
            </div>

            <!-- Payment Methods Summary -->
            <div class="card mt-3">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Payment Breakdown</h5>
                </div>
                <div class="card-body">
                    @foreach($paymentBreakdown as $method => $amount)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span class="badge bg-secondary">{{ ucfirst($method) }}</span>
                            <strong>₵{{ number_format($amount, 2) }}</strong>
                        </div>
                    </div>
                    @endforeach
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
