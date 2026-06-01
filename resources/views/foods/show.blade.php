@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('foods.index') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Back to Menu
    </a>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <img src="{{ $food->image_url }}" 
                     class="card-img-top" alt="{{ $food->name }}" style="height: 400px; object-fit: cover;">
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title">{{ $food->name }}</h1>
                    <p class="text-muted mb-3">
                        <i class="bi bi-tag"></i> {{ $food->category->name ?? 'N/A' }}
                    </p>

                    <p class="card-text">{{ $food->description }}</p>

                    <div class="row my-4">
                        <div class="col-6">
                            <div class="dashboard-card bg-primary text-white rounded">
                                <h5 class="mb-0">Price</h5>
                                <h2 class="mb-0">₵{{ number_format($food->price, 2) }}</h2>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="dashboard-card bg-{{ $food->isLowStock() ? 'danger' : 'success' }} text-white rounded">
                                <h5 class="mb-0">Stock</h5>
                                <h2 class="mb-0">{{ $food->quantity }}</h2>
                            </div>
                        </div>
                    </div>

                    @if(auth()->check())
                        @if(auth()->user()->isAdmin())
                        <div class="d-flex gap-2">
                            <a href="{{ route('foods.edit', $food) }}" class="btn btn-warning flex-grow-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('foods.destroy', $food) }}" method="POST" class="flex-grow-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                        @else
                        <form action="{{ route('cart.add', $food) }}" method="POST">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $food->quantity }}" 
                                       class="form-control" placeholder="Quantity">
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </form>
                        @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login to Order
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
