@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/cars/tables.css') }}">

<div class="form--wrapper">
    <div class="form--container">
        <h3 class="form--title">Add New Car</h3>

        <!-- Form untuk menambah data car -->
        <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Name Car -->
            <div class="form-group">
                <label for="name_car">Name Car</label>
                <input type="text" name="name_car" id="name_car" value="{{ old('name_car') }}" required>
                @error('name_car')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Plate Number -->
            <div class="form-group">
                <label for="plat">Plate Number</label>
                <input type="text" name="plat" id="plat" value="{{ old('plat') }}" required>
                @error('plat')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Speed -->
            <div class="form-group">
                <label for="speed">Speed (km/h)</label>
                <input type="number" name="speed" id="speed" value="{{ old('speed') }}" required>
                @error('speed')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Seats -->
            <div class="form-group">
                <label for="seats">Seats</label>
                <input type="number" name="seats" id="seats" value="{{ old('seats') }}" required>
                @error('seats')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Description -->
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description">{{ old('description') }}</textarea>
                @error('description')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <!-- Car Price -->
            <div class="form-group">
                <label for="price">Price Per Day</label>
                <input type="number" name="price_perday" id="price_perday" step="0.01" value="{{ old('price_perday', $cars->price_perday ?? '') }}" required>
                @error('price_perday')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Image -->
            <div class="form-group">
                <label for="image">Car Image</label>
                <input type="file" name="image" id="image">
                @error('image')
                <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <button type="submit" class="submit--button">Save Car</button>
            </div>
        </form>
    </div>
</div>

@endsection