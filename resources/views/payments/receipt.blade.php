@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-receipt"></i> Receipt</h4>
                    <button onclick="window.print()" class="btn btn-sm btn-light">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4 pb-4 border-bottom">
                        <h2><i class="bi bi-shop"></i> Smart CIVE Cafeteria</h2>
                        <p class="text-muted mb-0">Order Receipt</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <p>
                                <strong>Order Number:</strong><br>
                                #{{ $order->id }}
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p>
                                <strong>Date & Time:</strong><br>
                                {{ $order->created_at->format('M d, Y H:i A') }}
                            </p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <p>
                                <strong>Customer:</strong><br>
                                {{ $order->user->name }}<br>
                                {{ $order->user->email }}
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p>
                                <strong>Status:</strong><br>
                                <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive mb-4 pb-4 border-bottom">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->food->name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">₵{{ number_format($item->price, 2) }}</td>
                                    <td class="text-end">₵{{ number_format($item->quantity * $item->price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6"></div>
                        <div class="col-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₵{{ number_format($order->total_price, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                                <span>Delivery Fee:</span>
                                <span>FREE</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <strong>Total Amount:</strong>
                                <strong>₵{{ number_format($order->total_price, 2) }}</strong>
                            </div>
                        </div>
                    </div>

                    @if($order->payment)
                    <div class="alert alert-success">
                        <h6 class="mb-2"><i class="bi bi-check-circle-fill"></i> Payment Confirmed</h6>
                        <p class="mb-2">
                            <strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment->payment_method)) }}<br>
                            <strong>Amount Paid:</strong> ₵{{ number_format($order->payment->amount, 2) }}<br>
                            <strong>Payment Date:</strong> {{ $order->payment->payment_date->format('M d, Y H:i A') }}
                        </p>
                    </div>
                    @endif

                    <div class="text-center pt-4 border-top text-muted">
                        <p class="mb-0">Thank you for your order!</p>
                        <p class="mb-0">Receipt #{{ $order->id }}-{{ str_pad($order->payment->id ?? 0, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 no-print">
                <a href="{{ route('orders.index') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none; }
        body { background: white; }
        .card { box-shadow: none; border: none; }
    }
</style>
@endsection
