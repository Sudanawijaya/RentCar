<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman registrasi
     */
    public function indexRegister()
    {
        return view('auth.register');
    }

    /**
     * Tampilkan halaman login
     */
    public function indexLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses registrasi
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // Pastikan email unik
            'password' => 'required|string|min:8|confirmed', // Password confirmation harus sesuai
        ]);
    
        // Jika validasi berhasil, buat user baru
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user', // Atur role sesuai kebutuhan
        ]);
    
        // Setelah berhasil, redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }
    
    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check if the user is an admin
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/dashboard'); // Redirect to the dashboard
            }

            // Redirect non-admin users to the home page or any other page
            return redirect()->intended('/mainpage');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Logout pengguna
        $request->session()->invalidate(); // Ensure session is invalidated after logout
        $request->session()->regenerateToken(); // Regenerate CSRF token to prevent session fixation attacks
    
        return redirect()->route('login')->with('success', 'Logout berhasil.'); // Redirect ke halaman login
    }
    
}
