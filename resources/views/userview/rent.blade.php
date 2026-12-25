<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil</title>
    <link rel="stylesheet" href="{{ asset('css/rent.css') }}" />
</head>

<body>
    <div class="form-container">
        <h2>Form Pemesanan Rental Mobil</h2>
        <form action="{{ route('after.store') }}" method="POST" id="rentalForm" onsubmit="return handleSubmit()">
            @csrf <!-- Token CSRF untuk keamanan -->
            <div class="form-row">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-row">
                <label for="phone">No. Telepon:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-row">
                <label for="car">Mobil:</label>
                <select id="car" name="car" required onchange="calculateTotalPrice()">
                    <option value="">Pilih Mobil</option>
                    @foreach ($cars as $car)
                    <option value="{{ $car->id_cars }}" data-price="{{ $car->price_perday }}">{{ $car->name_car }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <label for="startDate">Tanggal Mulai:</label>
                <input type="date" id="startDate" name="startDate" required onchange="calculateTotalPrice()">
            </div>
            <div class="form-row">
                <label for="endDate">Tanggal Selesai:</label>
                <input type="date" id="endDate" name="endDate" required onchange="calculateTotalPrice()">
            </div>
            <div class="form-row">
                <label for="price">Harga Total:</label>
                <span id="price">$0</span> 
            </div>

            <div class="form-row">
                <label for="payment">Metode Pembayaran:</label>
                <select id="payment" name="payment" required>
                    <option value="">Pilih Metode Pembayaran</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Kartu Kredit">Kartu Kredit</option>
                    <option value="Gopay">Gopay</option>
                    <option value="Dana">Dana</option>
                </select>
            </div>
            <div class="submit-button">
                <button type="submit">Pesan Sekarang</button>
            </div>
        </form>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="notification" id="notification">Terima kasih! Pemesanan Anda berhasil.</div>
    </div>

  
    <script src="{{ asset('js/form.js') }}"></script>
</body>

</html>