@extends('navigation')

@section('ganti')

<link rel="stylesheet" href="{{ asset('css/dashboard/cars/cars-table.css') }}">

<div class="table--wrapper">
    <div class="header--container">
        <h3 class="main--title">Cars Data</h3>
        <!-- Tombol untuk menuju halaman create -->
        <a href="{{ route('cars.create') }}" class="create--button">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-plus">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                <path d="M9 12h6" />
                <path d="M12 9v6" />
            </svg>
        </a>
    </div>

    <!-- Pesan Success/Error -->
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @elseif(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="table--container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name Car</th>
                <th>Description</th>
                <th>Price Per Day</th>
                <th>Speed</th>
                <th>Seats</th>
                <th>Plate Number</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cars as $index => $cars)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $cars->name_car }}</td> <!-- Display car name -->
                <td>{{ $cars->description }}</td> <!-- Display car description -->
                <td>{{ number_format($cars->price_perday, 2) }}</td> <!-- Display car description -->
                <td>{{ $cars->speed }} km/h</td> <!-- Display car speed -->
                <td>{{ $cars->seats }}</td> <!-- Display number of seats -->
                <td>{{ $cars->plat }}</td> <!-- Display car plate number -->
                <td>
                    <img src="{{ asset('storage/'.$cars->image) }}" alt="{{ $cars->name_car }}" width="100" height="auto"> <!-- Display car image -->
                </td>
                <td class="td--icon">

                <!-- Button view -->
                <a href="{{ route('cars.show', $cars->id_cars) }}" class="view--button" title="View Rental">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path
                            d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                    </svg>
                </a>


                <!-- edit button -->
                    <a href="{{ route('cars.edit', $cars->id_cars) }}" class="edit--button" title="Edit Rental">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                            </a>
                <!-- button delete -->
                    <form action="{{ route('cars.destroy', $cars->id_cars) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this car?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete--button" title="Delete Rental">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 7l16 0" />
                                        <path d="M10 11l0 6" />
                                        <path d="M14 11l0 6" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</div>

@endsection