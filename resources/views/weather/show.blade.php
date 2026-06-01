@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4"><i class="bi bi-cloud-sun"></i> Weather in {{ $city }}</h1>

    @if($weather)
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="card-title">{{ $weather['main']['temp'] }}°C</h3>
                    <p class="card-text text-muted">{{ ucfirst($weather['weather'][0]['description']) }}</p>
                    
                    <div class="row mt-4">
                        <div class="col-6">
                            <p>
                                <strong>Feels Like</strong><br>
                                {{ $weather['main']['feels_like'] }}°C
                            </p>
                        </div>
                        <div class="col-6">
                            <p>
                                <strong>Humidity</strong><br>
                                {{ $weather['main']['humidity'] }}%
                            </p>
                        </div>
                        <div class="col-6">
                            <p>
                                <strong>Wind Speed</strong><br>
                                {{ $weather['wind']['speed'] }} m/s
                            </p>
                        </div>
                        <div class="col-6">
                            <p>
                                <strong>Pressure</strong><br>
                                {{ $weather['main']['pressure'] }} mb
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i> Unable to fetch weather data. Please try again later.
    </div>
    @endif
</div>
@endsection
