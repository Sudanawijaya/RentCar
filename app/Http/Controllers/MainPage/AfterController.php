<?php

namespace App\Http\Controllers\MainPage;

use App\Models\Cars;
use App\Models\Rental;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AfterController extends Controller
{
    public function index()
    {
        // Ambil data mobil
        $cars = Cars::all();
    
        // Ambil data pengguna yang sedang login
        $user = Auth::user();
    
        // Ambil data rental berdasarkan ID pengguna
        $rentals = Rental::where('id_users', Auth::id())->get();

    
        // Kirim data ke view
        return view('userview.after', compact('cars', 'user', 'rentals'));
    }
    
    public function indexstruk()
    {
        $cars = Cars::all();
    
        // Ambil data pengguna yang sedang login
        $user = Auth::user();
    
        // Ambil data rental berdasarkan ID pengguna
        $rentals = Rental::where('id_users', Auth::id())->get();

    
        // Kirim data ke view
        return view('userview.struk', compact('cars', 'user', 'rentals'));
    }
    public function create()
    {
        // Ambil data mobil dari database
        $cars = Cars::all();

        // Kirim data ke view
        return view('userview.rent', compact('cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string',
            'car' => 'required|exists:cars,id_cars',
            'startDate' => 'required|date|before:endDate',
            'endDate' => 'required|date|after:startDate',
            'payment' => 'required|string',
        ]);

        // Ambil detail mobil dan hitung harga sewa
        $car = Cars::find($request->car);
        $startDate = Carbon::parse($request->startDate);
        $endDate = Carbon::parse($request->endDate);
        $totalPrice = $car->calculateRentalPrice($startDate, $endDate);

        // Simpan data rental ke database
        $rental = new Rental();
        $rental->id_cars = $request->car;
        $rental->id_users = Auth::id();
        $rental->name_car = $car->name_car;
        $rental->plat = $car->plat;
        $rental->tanggal_disewa = $startDate;
        $rental->tanggal_kembali = $endDate;
        $rental->name = $request->name;
        $rental->phone = $request->phone;
        $rental->price = $totalPrice;
        $rental->payment = $request->payment;
        $rental->status = 'pending'; // Status awal bisa 'pending'
        $rental->save();

        return redirect()->route('after.index')->with('success', 'Pemesanan berhasil!');
    }

    /**
     * Show the rental receipt based on rental ID.
     */
    public function show(string $id_rentals)
{
    // Ambil data rental berdasarkan ID
    $rental = Rental::findOrFail($id_rentals);

    // Kirim data rental ke view 'struk_penyewaan' untuk menampilkan detail
    return view('userview.struk', compact('rental'));
}

}
