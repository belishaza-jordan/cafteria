@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4"><i class="bi bi-star"></i> Recommendations & Top Selling Foods</h1>

    <div class="row">
        <div class="col-12">
            <h3 class="mb-3"><i class="bi bi-lightning-charge"></i> Recommended For You</h3>
        </div>
    </div>

    <div class="row mb-5">
        @forelse($recommendations as $food)
        <div class="col-md-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100">
                <img src="{{ $food->image_url }}" 
                     class="card-img-top" alt="{{ $food->name }}" style="height: 150px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $food->name }}</h5>
                    <p class="card-text small">₵{{ number_format($food->price, 2) }}</p>
                </div>
                <div class="card-footer bg-white">
                    <form action="{{ route('cart.add', $food->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No recommendations available yet. Start ordering to get personalized recommendations!</div>
        </div>
        @endforelse
    </div>

    <hr class="my-5">

    <div class="row">
        <div class="col-12">
            <h3 class="mb-3"><i class="bi bi-fire"></i> Top Selling Foods</h3>
        </div>
    </div>

    <div class="row">
        @forelse($topSelling as $food)
        <div class="col-md-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100">
                <img src="{{ $food->image_url }}" 
                     class="card-img-top" alt="{{ $food->name }}" style="height: 150px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $food->name }}</h5>
                    <p class="card-text small">
                        ₵{{ number_format($food->price, 2) }}<br>
                        <i class="bi bi-star-fill text-warning"></i> {{ $food->total_quantity }} sold
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <form action="{{ route('cart.add', $food->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success w-100">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No sales data available yet.</div>
        </div>
        @endforelse
    </div>
</div>
@endsection
