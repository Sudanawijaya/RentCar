<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>All Stars Rentcar | Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="logo"></div>
        <ul class="menu">
            <li class="{{ Request::is('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="dropdown {{ Request::is('components*') ? 'active' : '' }}">
    <a href="#">
        <i class="fas fa-cogs"></i>
        <span>Tabel</span>
        <i class="fas fa-chevron-down toggle-icon"></i>
    </a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('cars.index') }}">Tables Mobil</a></li>
                    <li><a href="{{ route('user.index') }}">Tables User</a></li>
                    <li><a href="{{ route('rentals.index') }}">Tables Sewa</a></li>
                </ul>
            </li>
            <li class="{{ Request::is('after*') ? 'active' : '' }}">
                <a href="{{ route('after.index') }}">
                    <i class="fas fa-globe"></i>
                    <span>Halaman Web</span>
                </a>
            </li>

            <li class="logout">
                <form action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <div class="main--content">
        <div class="header--wrapper">
            <div class="header--title">
                <h2>All Stars Rentcar</h2>
                <span>Smooth Rides, Lasting Memories</span>
            </div>
            <div class="user--info">
                <div class="search--box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" placeholder="Search">
                </div>
                <h6> {{ Auth::user()->name }}</h6>
                <img src="{{ asset('img/profil.jpg') }}" alt="bg">
            </div>
        </div>

        @yield('ganti')
    </div>

    {{-- ApexCharts --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.54.1/apexcharts.min.js"></script>
</body>
</html>
