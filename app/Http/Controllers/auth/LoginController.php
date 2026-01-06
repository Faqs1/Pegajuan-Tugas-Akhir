<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email/NIM/NIP wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);
        
        $identifier = $request->input('email');
        $password = $request->input('password');
        
        // Tambahkan remember me
        $remember = $request->has('remember');

        // Cek apakah user ditemukan
        $user = User::where('email', $identifier)
                    ->orWhere('nim', $identifier)
                    ->orWhere('nip', $identifier)
                    ->first();

        if (!$user) {
            // User tidak ditemukan
            return back()->withErrors([
                'email' => 'Email/Password anda SALAH, Silahkan coba lagi',
            ])->withInput($request->only('email', 'remember'));
        }

        // Cek status akun
        if (isset($user->is_active) && $user->is_active === false) {
            return back()->withErrors([
                'email' => 'Akun Anda dinonaktifkan. Hubungi administrator.',
            ])->withInput($request->only('email', 'remember'));
        }

        // Dapatkan credentials yang benar
        $credentials = $this->getCredentials($identifier, $password);

        // Coba login dengan credentials yang benar
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
          
            
            // Redirect berdasarkan role
            return $this->redirectBasedOnRole($user);
        }

        // Jika sampai sini, berarti password salah
        // Tapi kita perlu pastikan user ditemukan
        
        // Cek password manual untuk memberikan pesan error yang lebih spesifik
        $correctField = $this->getUserField($identifier);
        
        if ($correctField) {
            // User ditemukan tapi password salah
            return back()->withErrors([
                'password' => 'Password yang Anda masukkan salah.',
            ])->withInput($request->only('email', 'remember'));
        }

        // Fallback error
        return back()->withErrors([
            'email' => 'Terjadi kesalahan saat login.',
        ])->withInput($request->only('email', 'remember'));
    }

    private function getUserField($identifier)
    {
        $user = User::where('email', $identifier)
                    ->orWhere('nim', $identifier)
                    ->orWhere('nip', $identifier)
                    ->first();

        if ($user) {
            if ($user->email === $identifier) {
                return 'email';
            } elseif ($user->nim === $identifier) {
                return 'nim';
            } elseif ($user->nip === $identifier) {
                return 'nip';
            }
        }
        
        return null;
    }

    private function getCredentials($identifier, $password)
    {
        $field = $this->getUserField($identifier);
        
        if ($field) {
            return [
                $field => $identifier,
                'password' => $password
            ];
        }

        // Default fallback
        return ['email' => $identifier, 'password' => $password];
    }

    private function redirectBasedOnRole($user)
    {
        return match($user->role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'dosen' => redirect()->intended(route('dosen.dashboard')),
            'mahasiswa' => redirect()->intended(route('mahasiswa.dashboard')),
            default => redirect()->intended('/')
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('status', 'Anda telah logout.');
    }
}