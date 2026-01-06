<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\mahasiswa;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
      // Tampilkan form registrasi mahasiswa
    public function showRegistrationMahasiswaForm()
    {
        return view('auth.registrasi-mahasiswa');
    }

    public function register( Request $request)
    {
        $validator= Validator::make ($request->all(),
        [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:mahasiswa,dosen,admin',
            'nim' => 'required_if:role,mahasiswa|nullable|unique:users',
            'nip' => 'required_if:role,dosen,admin|nullable|unique:users',
        ]);
          if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

    }
    // Proses registrasi mahasiswa
    public function registerMahasiswa(Request $request)
    {
        $validator =Validator::make($request->all(),
        [
            'name' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:users,nim',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);
         if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user=User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => $request->password,  // Auto-hash via mutator
            'role' => 'mahasiswa',
              // Null untuk mahasiswa
        ]);
        Auth::login($user);
        return redirect()->route('login')->with('success', 'Akun mahasiswa berhasil dibuat! Silakan login.');
    }

    // Tampilkan form registrasi dosen
    public function showDosenRegistrationForm()
    {
        return view('auth.register-dosen');
    }

    // Proses registrasi dosen
    public function registerDosen(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|string|max:20|unique:users,nip',  // NIP dosen
            'lab_dosen' => 'required|in:Striker,Desepticon,Seigo',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ],[
            'name.required' => 'Nama wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'lab_dosen.required' => 'Laboratorium wajib dipilih.',
            'lab_dosen.in' => 'Laboratorium tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);
      
        try {
            DB::beginTransaction();

            // 1. Buat user dosen
            $user = User::create([
                'name' => $request->name,
                'nip' => $request->nip,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'dosen',
                'is_admin' => false,
            ]);

            // 2. Buat record di tabel dosens
            Dosen::create([
                'user_id' => $user->id,
                'nip' => $request->nip,
                'nama' => $request->name,
                'email' => $request->email,
                'lab_dosen' => $request->lab_dosen,
            ]);

            DB::commit();

            return redirect()->route('login')
                ->with('success', 'Registrasi dosen berhasil! Silakan login.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->with('error', 'Registrasi gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function showAdminRegistrationForm()
    {
        // Hanya admin yang bisa akses
        if (!Auth::check() || !Auth::user()->role !=='admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak. Hanya admin yang bisa mendaftarkan admin.');
        }

        return view('auth.register-admin');
    }

    // Proses registrasi admin
    public function registerAdmin(Request $request)
    {
        // Hanya admin yang bisa akses
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',

        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi admin berhasil!');
    }


}
