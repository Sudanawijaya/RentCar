@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/cars/view.css') }}">
<div class="container">
    <div class="header">
        <h1>Detail Car</h1>
        <a href="{{ route('cars.index') }}" class="btn-back">Kembali</a>
    </div>
    <div class="grid-layout">
        <!-- Car Details Section -->
        <div class="details">
            <h2>{{ $cars->name_car }}</h2>
            <p class="plat">Plat: {{ $cars->plat }}</p>
            <div class="specs">
                <p><span>Speed:</span> {{ $cars->speed }} km/h</p>
                <p><span>Seats:</span> {{ $cars->seats }}</p>
                <p><span>Description:</span> {{ $cars->description ? $cars->description : 'No description available' }}</p>
            </div>
        </div>

        <!-- Car Image Section -->
        @if($cars->image)
        <div class="image">
            <h3>Car Image</h3>
            <img src="{{ asset('storage/' . $cars->image) }}" alt="Car Image" class="car-image">

        </div>
        @endif

        <!-- Additional Information Section -->
        <div class="features">
            <h3>Additional Information</h3>
            <ul>
                <li>Last Updated: {{ \Carbon\Carbon::parse($cars->updated_at)->format('d M Y') }}</li>
                <li>Created On: {{ \Carbon\Carbon::parse($cars->created_at)->format('d M Y') }}</li>
            </ul>
        </div>
    </div>
</div>

@endsection
