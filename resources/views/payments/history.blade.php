@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4"><i class="bi bi-receipt"></i> Payment History</h1>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>
                        <strong>#{{ $payment->order_id }}</strong>
                    </td>
                    <td>₵{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                    </td>
                    <td>{{ $payment->payment_date->format('M d, Y H:i A') }}</td>
                    <td>
                        <span class="badge bg-success">{{ ucfirst($payment->status) }}</span>
                    </td>
                    <td>
                        <a href="{{ route('payments.receipt', $payment->order) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-receipt"></i> Receipt
                        </a>
                        <a href="{{ route('orders.show', $payment->order) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i> Order
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="bi bi-inbox"></i> No payments found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
