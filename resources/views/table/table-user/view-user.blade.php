@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/user/view.css') }}">
<div class="container">
    <div class="header">
        <h1>Detail User</h1>
        <a href="{{ route('user.index') }}" class="btn-back">Kembali</a>
    </div>
    <div class="grid-layout">
        <div class="details">
            <h2>{{ $User->name }}</h2>
            <p class="role">Role: {{ ucfirst($User->role) }}</p>
            <div class="specs">
                <p><span>Email:</span> {{ $User->email }}</p>
                <p><span>Joined On:</span> {{ \Carbon\Carbon::parse($User->created_at)->format('d M Y') }}</p>
            </div>
        </div>
        <div class="features">
            <h3>Additional Information</h3>
            <ul>
                <li>Last Updated: {{ \Carbon\Carbon::parse($User->updated_at)->format('d M Y') }}</li>
                <li>Created Updated: {{ \Carbon\Carbon::parse($User->created_at)->format('d M Y') }}</li>
            </ul>
        </div>
    </div>
</div>

@endsection
