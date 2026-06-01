@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-credit-card"></i> Payment</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <p class="text-muted">Order #{{ $order->id }}</p>
                        <h3 class="mb-0">
                            Amount to Pay: <strong>₵{{ number_format($order->total_price, 2) }}</strong>
                        </h3>
                    </div>

                    <form action="{{ route('payments.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="order_id" value="{{ $order->id }}">

                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount (₵) *</label>
                            <input type="number" name="amount" id="amount" step="0.01" class="form-control" 
                                   value="{{ $order->total_price }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method *</label>
                            <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                <option value="">Select Payment Method</option>
                                <option value="cash">Cash</option>
                                <option value="card">Debit/Credit Card</option>
                                <option value="mobile_money">Mobile Money</option>
                            </select>
                            @error('payment_method')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div id="card-details" style="display: none;">
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Card Number</label>
                                <input type="text" name="card_number" id="card_number" class="form-control" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="card_expiry" class="form-label">Expiry (MM/YY)</label>
                                    <input type="text" name="card_expiry" id="card_expiry" class="form-control" placeholder="12/25">
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="card_cvv" class="form-label">CVV</label>
                                    <input type="text" name="card_cvv" id="card_cvv" class="form-control" placeholder="123">
                                </div>
                            </div>
                        </div>

                        <div id="mobile-details" style="display: none;">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Phone Number</label>
                                <input type="tel" name="phone_number" id="phone_number" class="form-control" placeholder="+233 XX XXX XXXX">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-2" style="padding: 10px; font-size: 1rem;">
                            <i class="bi bi-check-circle"></i> Confirm Payment
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-secondary w-100">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('payment_method').addEventListener('change', function() {
    document.getElementById('card-details').style.display = this.value === 'card' ? 'block' : 'none';
    document.getElementById('mobile-details').style.display = this.value === 'mobile_money' ? 'block' : 'none';
});
</script>
@endsection
