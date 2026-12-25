@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/cars/tables.css') }}">

<div class="form--wrapper">
    <div class="header--container">
        <h3>Edit Car</h3>
    </div>

    <form action="{{ route('cars.update', $cars->id_cars) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <!-- Using PUT method to update data -->

        <!-- Car Name -->
        <div class="form-group">
            <label for="name_car">Car Name</label>
            <input type="text" name="name_car" id="name_car" value="{{ old('name_car', $cars->name_car) }}" required>
            @error('name_car')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- License Plate -->
        <div class="form-group">
            <label for="plat">License Plate</label>
            <input type="text" name="plat" id="plat" value="{{ old('plat', $cars->plat) }}" required>
            @error('plat')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Speed -->
        <div class="form-group">
            <label for="speed">Speed (km/h)</label>
            <input type="number" name="speed" id="speed" value="{{ old('speed', $cars->speed) }}" required>
            @error('speed')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Seats -->
        <div class="form-group">
            <label for="seats">Seats</label>
            <input type="number" name="seats" id="seats" value="{{ old('seats', $cars->seats) }}" required>
            @error('seats')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description">{{ old('description', $cars->description) }}</textarea>
            @error('description')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <!-- Car Price -->
        <div class="form-group">
    <label for="price_perday">Price</label>
    <input type="number" name="price_perday" id="price_perday" step="0.01" 
           value="{{ old('price_perday', $cars->price_perday ?? '') }}" required>
</div>


        <!-- Car Image -->
        <div class="form-group">
            <label for="image">Car Image</label>
            <input type="file" name="image" id="image">
            @error('image')
            <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group">
            <button type="submit" class="submit--button">Update Car</button>
        </div>
    </form>
</div>

@endsection