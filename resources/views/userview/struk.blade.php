<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penyewaan Mobil</title>
    <style>
        /* Global Reset */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex; /* Flexbox untuk tengah halaman */
            flex-direction: column;
            align-items: center; /* Tengah horizontal */
            justify-content: center; /* Tengah vertikal */
            min-height: 100vh;
        }

        /* Wrapper untuk semua struk */
        .receipts-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center; /* Posisi horizontal */
            gap: 20px; /* Jarak antar struk */
            max-width: 1200px;
        }

        /* Receipt Card */
        .receipt-container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            padding: 20px;
            color: #333;
            text-align: center;
            border: 1px solid #ddd;
        }

        /* Header */
        .receipt-header {
            font-size: 20px;
            font-weight: bold;
            color: #133E87;
            margin-bottom: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        /* Details */
        .receipt-details {
            text-align: left;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .receipt-details div {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
        }
        .label {
            font-weight: bold;
            color: #133E87;
        }

        /* Total Price */
        .receipt-total {
            font-size: 18px;
            font-weight: bold;
            color: #133E87;
            background-color: #f0f4fa;
            border-radius: 8px;
            padding: 10px;
            margin-top: 15px;
        }

        /* Footer */
        .receipt-footer {
            font-size: 12px;
            color: #888;
            font-style: italic;
            margin-top: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        /* Back Button */
        .back-button {
            display: inline-block;
            margin-top: 30px; /* Jarak dari wrapper struk */
            padding: 10px 20px;
            font-size: 14px;
            color: #fff;
            background-color: #133E87;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #0d2c63;
        }
    </style>
</head>
<body>
    @if ($rentals->isEmpty())
        <p>Tidak ada struk penyewaan.</p>
    @else
        <div class="receipts-wrapper">
            @foreach ($rentals as $rental)
                <div class="receipt-container">
                    <div class="receipt-header">Struk Penyewaan Mobil</div>
                    <div class="receipt-details">
                        <div><span class="label">Nama:</span> <span>{{ $rental->name }}</span></div>
                        <div><span class="label">No Telepon:</span> <span>{{ $rental->phone }}</span></div>
                        <div><span class="label">Mobil:</span> <span>{{ $rental->name_car }}</span></div>
                        <div><span class="label">Nomor Plat:</span> <span>{{ $rental->plat }}</span></div>
                        <div><span class="label">Tanggal Mulai:</span> 
                            <span>{{ \Carbon\Carbon::parse($rental->tanggal_disewa)->format('d-m-Y') }}</span>
                        </div>
                        <div><span class="label">Tanggal Selesai:</span> 
                            <span>{{ \Carbon\Carbon::parse($rental->tanggal_kembali)->format('d-m-Y') }}</span>
                        </div>
                        <div><span class="label">Metode Pembayaran:</span> <span>{{ $rental->payment }}</span></div>
                    </div>
                    <div class="receipt-total">Total: Rp{{ number_format($rental->price, 0, ',', '.') }}</div>
                    <div class="receipt-footer">Terima kasih telah menggunakan layanan kami</div>
                </div>
            @endforeach
        </div>
    @endif
    <a href="{{ route('after.index') }}" class="back-button">Kembali ke Halaman Utama</a>
</body>
</html>
