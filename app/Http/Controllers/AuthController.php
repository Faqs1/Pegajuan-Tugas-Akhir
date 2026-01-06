<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use app\Models\mahasiswa;
use App\Models\User;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
   /**
     * Tampilkan form login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Tampilkan form register.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi user/mahasiswa.
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:255|unique:users,nim',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nim.unique' => 'NIM sudah terdaftar',
            'email.unique' => 'Email sudah terdaftar'
        ]);

        try {
            // Buat user baru
            $user = User::create([
                'name' => $request->name,
                'nim' => $request->nim,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'mahasiswa', // Set role sebagai mahasiswa
            ]);

            // Buat data mahasiswa terkait
            Mahasiswa::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'nim' => $request->nim,
                'email' => $request->email
            ]);

            // Login otomatis setelah registrasi
            Auth::login($user);

            return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');

        } catch (\Exception $e) {
            // Error handling: Rollback atau log error
            return back()->withErrors(['error' => 'Registrasi gagal. Coba lagi atau hubungi admin.'])->withInput();
        }
    }
}
