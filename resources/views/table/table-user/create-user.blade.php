@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/user/tables.css') }}">

<div class="form--wrapper">
    <div class="form--container">
        <h3 class="form--title">Add New User</h3>
        
        <!-- Form untuk menambah data user -->
        <form action="{{ route('user.store') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Role -->
            <div class="form-group">
                <label for="role">Role</label>
                <select name="role" id="role" required>
                    <option value="admin" {{ old('status') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ old('status') == 'user' ? 'selected' : '' }}>User</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" value="{{ old('password') }}" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password Confirmation -->
            <div class="form-group">
                <label for="password_confirmation">Password Confirmation</label>
                <input type="password" name="password_confirmation" id="password_confirmation" value="{{ old('password_confirmation') }}" required>
                @error('password_confirmation')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <button type="submit" class="submit--button">Save User</button>
            </div>
        </form>
    </div>
</div>

@endsection
