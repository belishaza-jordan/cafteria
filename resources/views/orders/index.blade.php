@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4"><i class="bi bi-list-check"></i> My Orders</h1>

    @forelse($orders as $order)
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">Order #{{ $order->id }}</h5>
                <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
            </div>
            <div>
                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'ready' ? 'info' : ($order->status == 'preparing' ? 'warning' : 'secondary')) }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Food Name</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->food->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₵{{ number_format($item->price, 2) }}</td>
                            <td>₵{{ number_format($item->quantity * $item->price, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <h5>Total: <strong>₵{{ number_format($order->total_price, 2) }}</strong></h5>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <div>
                @if($order->payment)
                    <small class="text-muted">
                        <i class="bi bi-check-circle-fill text-success"></i> Paid via {{ ucfirst($order->payment->payment_method) }}
                    </small>
                @else
                    <small class="text-danger">Payment pending</small>
                @endif
            </div>
            <div>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                @if(!$order->isCompleted() && !$order->payment)
                <a href="{{ route('payments.create', $order) }}" class="btn btn-sm btn-success">Pay Now</a>
                @endif
                @if(!$order->isCompleted() && !$order->payment)
                <form action="{{ route('orders.cancel', $order) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Cancel</button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> You haven't placed any orders yet.
        <a href="{{ route('foods.index') }}">Start ordering now!</a>
    </div>
    @endforelse

    <div class="d-flex justify-content-center mt-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection
