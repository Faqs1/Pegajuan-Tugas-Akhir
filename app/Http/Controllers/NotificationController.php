<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Gunakan query langsung dengan pagination
        $notifications = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Decode data untuk setiap notification
        $notifications->getCollection()->transform(function ($notification) {
            $notification->data = json_decode($notification->data, true);
            return $notification;
        });

        $unreadCount = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->whereNull('read_at')
            ->count();

        return view('dosen.notifications', compact('notifications', 'unreadCount'));
    }

    public function markAsRead($id)
    {
        $updated = DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => (bool)$updated]);
    }

    public function markAllAsRead()
    {
        $updated = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['success' => (bool)$updated]);
    }

    public function destroy($id)
    {
        $deleted = DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => (bool)$deleted]);
        }

        return back()->with('success', 'Notifikasi berhasil dihapus');
    }

    public function clearAll()
    {
        $deleted = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', Auth::id())
            ->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => (bool)$deleted]);
        }

        return back()->with('success', 'Semua notifikasi berhasil dihapus');
    }
}
