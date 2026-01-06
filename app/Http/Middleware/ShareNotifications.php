<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShareNotifications
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Hanya untuk user dosen
            if ($user->dosen) {
                $notifications = collect();
                $unreadCount = 0;
                
                try {
                    // Coba gunakan query manual
                    $notifications = DB::table('notifications')
                        ->where('notifiable_type', 'App\Models\User')
                        ->where('notifiable_id', $user->id)
                        ->orderBy('created_at', 'desc')
                        ->take(10)
                        ->get()
                        ->map(function($notification) {
                            $notification->data = json_decode($notification->data, true);
                            return $notification;
                        });

                    $unreadCount = DB::table('notifications')
                        ->where('notifiable_type', 'App\Models\User')
                        ->where('notifiable_id', $user->id)
                        ->whereNull('read_at')
                        ->count();
                        
                } catch (\Exception $e) {
                    // Jika tabel notifications belum ada, gunakan array kosong
                    $notifications = collect();
                    $unreadCount = 0;
                }
                
                // Share data ke semua view
                view()->share([
                    'notifications' => $notifications,
                    'unreadCount' => $unreadCount,
                ]);
            }
        }

        return $next($request);
    }
}