@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-cart3"></i> Menu</h1>
        </div>
        @if(auth()->check() && auth()->user()->isAdmin())
        <div class="col-md-4 text-end">
            <a href="{{ route('foods.create') }}" class="btn btn-primary">
                <i class="bi bi-plus"></i> Add Food
            </a>
        </div>
        @endif
    </div>

    <div class="row">
        @forelse($foods as $food)
        <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
            <div class="card h-100">
                <img src="{{ $food->image_url }}" 
                     class="card-img-top" alt="{{ $food->name }}" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $food->name }}</h5>
                    <p class="card-text text-muted small">{{ Str::limit($food->description, 50) }}</p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="h5 mb-0">₵{{ number_format($food->price, 2) }}</span>
                        <small class="text-{{ $food->isLowStock() ? 'danger' : 'success' }}">
                            <i class="bi bi-box"></i> {{ $food->quantity }}
                        </small>
                    </div>
                    <p class="text-muted small">{{ $food->category->name ?? 'N/A' }}</p>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('foods.show', $food) }}" class="btn btn-sm btn-outline-primary w-100 mb-2">
                        <i class="bi bi-eye"></i> View
                    </a>
                    @if(auth()->check())
                    <form action="{{ route('cart.add', $food) }}" method="POST">
                        @csrf
                        <div class="input-group input-group-sm mb-2">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $food->quantity }}" class="form-control">
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-cart-plus"></i> Add
                            </button>
                        </div>
                    </form>
                    @endif
                    @if(auth()->check() && auth()->user()->isAdmin())
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('foods.edit', $food) }}" class="btn btn-sm btn-warning flex-grow-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('foods.destroy', $food) }}" method="POST" class="flex-grow-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Are you sure?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">No foods available.</div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $foods->links() }}
    </div>
</div>
@endsection
