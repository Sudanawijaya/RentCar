<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ControllerUser extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // Mengambil semua data dari model user
        $user = User::all();

        // Mengirim data ke view 'tables' (pastikan file tables.blade.php ada di resources/views/)
        return view('table.table-user.tables-user', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Tampilkan form untuk membuat data user baru
        return view('table.table-user.create-user');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data yang diterima dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,user',
            'password' => 'required|string|min:8|confirmed', // Ensure confirmation
        ]);

        // Jika validasi berhasil, buat user baru
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Hash password
            'role' => $validated['role'], // Add role field
        ]);

        // Redirect ke halaman tabel dengan pesan sukses
        return redirect()->route('user.index')->with('success', 'User created successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id_user)
    {
        // Ambil data User berdasarkan ID
        $User = User::find($id_user);

        // Jika data tidak ditemukan, arahkan dengan pesan error
        if (!$id_user) {
            return redirect()->route('user.index')->with('error', 'user not found');
        }

        // Kirim data user ke view 'show' untuk menampilkan detail
        return view('table.table-user.view-user', compact('User'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_user)
    {
        // Ambil data user berdasarkan ID untuk diedit
        $user = User::find($id_user);

        // Jika user tidak ditemukan, tampilkan pesan error
        if (!$user) {
            return redirect()->route('users.index')->with('error', 'user not found');
        }

        // Tampilkan form edit
        return view('table.table-user.edit-user', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_user)
    {
        // Validating the form input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id_user . ',id_users', // Specify id_users as primary key
            'role' => 'required|string|in:admin,user',
            'password' => 'nullable|confirmed|min:8',
        ]);


        // Find the user by ID
        $user = User::findOrFail($id_user);

        // Update the user's information
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        // If a password was provided, hash it and update
        if ($request->filled('password')) {
            $user->password = bcrypt($validated['password']);
        }

        // Save the updated user
        $user->save();

        // Redirect or return success response
        return redirect()->route('user.index')->with('success', 'User updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id_user)
    {
        // Cari dan hapus data user berdasarkan ID
        $User = User::find($id_user);

        // Jika user tidak ditemukan, tampilkan pesan error
        if (!$User) {
            return redirect()->route('user.index')->with('error', 'user not found');
        }

        // Hapus data user
        $User->delete();

        // Redirect setelah berhasil dihapus
        return redirect()->route('user.index')->with('success', 'user deleted successfully');
    }
}
