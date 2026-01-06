<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{

    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Jika tidak ada roles yang ditentukan, izinkan akses
        if (empty($roles)) {
            return $next($request);
        }

        // Debug: lihat role user dan roles yang diizinkan
        // \Log::info('User role: ' . $user->role . ', Allowed roles: ' . implode(',', $roles));

        if (!in_array($user->role, $roles)) {
            // Redirect ke dashboard sesuai role
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki hak akses ke halaman ini.'),
                'dosen' => redirect()->route('dosen.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki hak akses ke halaman ini.'),
                'mahasiswa' => redirect()->route('mahasiswa.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki hak akses ke halaman ini.'),
                default => redirect()->route('dashboard')->with('error', 'Akses ditolak. Role tidak dikenali.'),
            };
        }

        return $next($request);
    }
}
