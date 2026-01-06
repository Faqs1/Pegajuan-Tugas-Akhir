<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class MahasiswaMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('==== MAHASISWA MIDDLEWARE DIPANGGIL ====');
        Log::info('URL: ' . $request->fullUrl());
        Log::info('Method: ' . $request->method());
        Log::info('Session ID: ' . session()->getId());
        
        if (!Auth::check()) {
            Log::info('User belum login');
            return redirect()->route('login');
        }

        $user = Auth::user();
        Log::info('User ID: ' . $user->id);
        Log::info('User Name: ' . $user->name);
        Log::info('User Email: ' . $user->email);
        Log::info('User Role: ' . $user->role);
        Log::info('User Session: ' . json_encode($request->session()->all()));

        if ($user->role !== 'mahasiswa') {
            Log::warning('Akses ditolak untuk user: ' . $user->name . ' (Role: ' . $user->role . ') ke rute mahasiswa');
            return redirect()->route('dashboard')->with('error', 'Akses hanya untuk mahasiswa.');
        }

        Log::info('Akses diberikan untuk mahasiswa: ' . $user->name);
        return $next($request);
    }
}