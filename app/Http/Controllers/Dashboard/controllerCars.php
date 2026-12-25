<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Cars;
use Illuminate\Http\Request;

class ControllerCars extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // Mengambil semua data dari model cars
        $cars = Cars::all();

        // Mengirim data ke view 'tables' (pastikan file tables.blade.php ada di resources/views/)
        return view('table.table-cars.tables-cars', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tampilkan form untuk membuat data cars baru
        return view('table.table-cars.create-cars');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the data
        $validated = $request->validate([
            'name_car' => 'required|string|max:255',
            'plat' => 'required|string|max:50',
            'speed' => 'required|numeric',
            'seats' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price_perday' => 'required|numeric|min:0', // Validate price as numeric and positive
        ]);
    
        // Handle image upload if exists
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('car_images', 'public');
        } else {
            $imagePath = null;
        }
    
        // Create a new car record
        Cars::create([
            'name_car' => $validated['name_car'],
            'plat' => $validated['plat'],
            'speed' => $validated['speed'],
            'seats' => $validated['seats'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'price_perday' => $validated['price_perday'], // Save price in the database
        ]);
    
        return redirect()->route('cars.index')->with('success', 'Car created successfully');
    }
    



    /**
     * Display the specified resource.
     */
    public function show(string $id_Cars)
    {
        // Ambil data cars berdasarkan ID
        $cars = Cars::find($id_Cars);

        // Jika data tidak ditemukan, arahkan dengan pesan error
        if (!$id_Cars) {
            return redirect()->route('cars.index')->with('error', 'cars not found');
        }

        // Kirim data cars ke view 'show' untuk menampilkan detail
        return view('table.table-cars.view-cars', compact('cars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_Cars)
    {
        // Ambil data cars berdasarkan ID untuk diedit
        $cars = Cars::find($id_Cars);

        // Jika cars tidak ditemukan, tampilkan pesan error
        if (!$cars) {
            return redirect()->route('cars.index')->with('error', 'cars not found');
        }

        // Tampilkan form edit
        return view('table.table-cars.edit-cars', compact('cars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_Cars)
    {
        // Mencari cars berdasarkan ID
        $cars = Cars::find($id_Cars);
    
        // Jika cars tidak ditemukan
        if (!$cars) {
            return redirect()->route('cars.index')->with('error', 'Car not found');
        }
    
        // Validasi input, termasuk price_perday
        $validated = $request->validate([
            'name_car' => 'required|string|max:255',
            'plat' => 'required|string|max:50',
            'speed' => 'required|numeric',
            'seats' => 'required|integer',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price_perday' => 'required|numeric|min:0', // Tambahkan validasi ini
        ]);
        
    
        // Initialize $imagePath ke path gambar saat ini (jika tidak ada gambar baru diunggah)
        $imagePath = $cars->image;
    
        // Cek apakah ada gambar baru yang diunggah
        if ($request->hasFile('image')) {
            // Simpan gambar baru dan ambil path-nya
            $imagePath = $request->file('image')->store('car_images', 'public');
    
            // Hapus gambar lama jika ada
            if ($cars->image && file_exists(storage_path('app/public/' . $cars->image))) {
                unlink(storage_path('app/public/' . $cars->image));
            }
        }
    
        // Update data car, termasuk kolom price_perday
        $cars->update([
            'name_car' => $validated['name_car'],
            'plat' => $validated['plat'],
            'speed' => $validated['speed'],
            'seats' => $validated['seats'],
            'description' => $validated['description'],
            'image' => $imagePath, // Save the image path in the database
            'price_perday' => $validated['price_perday'], // Pastikan ini ada
        ]);
        
    
    // Redirect ke halaman index dengan pesan sukses
    return redirect()->route('cars.index')->with('success', 'Car updated successfully');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_Cars)
    {
        // Cari dan hapus data cars berdasarkan ID
        $cars = cars::find($id_Cars);

        // Jika cars tidak ditemukan, tampilkan pesan error
        if (!$cars) {
            return redirect()->route('cars.index')->with('error', 'cars not found');
        }

        // Hapus data cars
        $cars->delete();

        // Redirect setelah berhasil dihapus
        return redirect()->route('cars.index')->with('success', 'cars deleted successfully');
    }
}
