@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Order #{{ $order->id }}</h4>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong>Order Date:</strong> {{ $order->created_at->format('M d, Y H:i A') }}<br>
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'ready' ? 'info' : ($order->status == 'preparing' ? 'warning' : 'secondary')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Food Name</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->food->name }}</strong><br>
                                        <small class="text-muted">{{ $item->food->category->name }}</small>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>₵{{ number_format($item->price, 2) }}</td>
                                    <td><strong>₵{{ number_format($item->quantity * $item->price, 2) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>₵{{ number_format($order->total_price, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($order->payment)
            <div class="card mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Payment Received</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Amount:</strong> ₵{{ number_format($order->payment->amount, 2) }}<br>
                        <strong>Method:</strong> {{ ucfirst($order->payment->payment_method) }}<br>
                        <strong>Date:</strong> {{ $order->payment->payment_date->format('M d, Y H:i A') }}
                    </p>
                    <a href="{{ route('payments.receipt', $order) }}" class="btn btn-sm btn-outline-success w-100">
                        <i class="bi bi-printer"></i> Print Receipt
                    </a>
                </div>
            </div>
            @else
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-exclamation-circle"></i> Payment Pending</h5>
                </div>
                <div class="card-body">
                    <p>Amount to pay: <strong class="h5">₵{{ number_format($order->total_price, 2) }}</strong></p>
                    <a href="{{ route('payments.create', $order) }}" class="btn btn-success w-100">
                        <i class="bi bi-credit-card"></i> Make Payment
                    </a>
                </div>
            </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Actions</h5>
                </div>
                <div class="card-body">
                    @if(!$order->isCompleted())
                        @if(!$order->payment)
                        <form action="{{ route('orders.cancel', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure you want to cancel this order?')">
                                <i class="bi bi-x-circle"></i> Cancel Order
                            </button>
                        </form>
                        @else
                        <p class="text-muted small text-center">Order is being prepared</p>
                        @endif
                    @else
                    <p class="text-success small text-center">
                        <i class="bi bi-check-circle-fill"></i> Order completed
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
