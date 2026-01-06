<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class DosenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('==== DOSEN MIDDLEWARE DIPANGGIL ====');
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

        if ($user->role !== 'dosen') {
            Log::warning('Akses ditolak untuk user: ' . $user->name . ' (Role: ' . $user->role . ') ke rute dosen');
            return redirect()->route('dashboard')->with('error', 'Akses hanya untuk dosen.');
        }

        Log::info('Akses diberikan untuk dosen: ' . $user->name);
        return $next($request);
    }
}