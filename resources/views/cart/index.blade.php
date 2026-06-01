@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4"><i class="bi bi-bag"></i> Shopping Cart</h1>

    @if(!empty($cartItems) && count($cartItems) > 0)
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Food Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item['food']->name }}</strong><br>
                                        <small class="text-muted">{{ $item['food']->category->name }}</small>
                                    </td>
                                    <td>₵{{ number_format($item['food']->price, 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.update', $item['food']->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <div class="input-group input-group-sm" style="width: 100px;">
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                    <td>₵{{ number_format($item['subtotal'], 2) }}</td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item['food']->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>₵{{ number_format($total, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                        <span>Delivery:</span>
                        <strong>FREE</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="h5">Total:</span>
                        <strong class="h5">₵{{ number_format($total, 2) }}</strong>
                    </div>

                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        @foreach($cartItems as $item)
                        <input type="hidden" name="items[{{ loop->index }}][food_id]" value="{{ $item['food']->id }}">
                        <input type="hidden" name="items[{{ loop->index }}][quantity]" value="{{ $item['quantity'] }}">
                        @endforeach

                        <button type="submit" class="btn btn-success w-100 mb-2" style="padding: 10px; font-size: 1.1rem;">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                    </form>

                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure?')">
                            <i class="bi bi-trash"></i> Clear Cart
                        </button>
                    </form>

                    <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-plus"></i> Add More Items
                    </a>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info" role="alert">
        <h4 class="alert-heading"><i class="bi bi-info-circle"></i> Cart is Empty</h4>
        <p>Your shopping cart is currently empty. Start adding items from our menu!</p>
        <a href="{{ route('foods.index') }}" class="btn btn-primary">
            <i class="bi bi-cart3"></i> Browse Menu
        </a>
    </div>
    @endif
</div>
@endsection
