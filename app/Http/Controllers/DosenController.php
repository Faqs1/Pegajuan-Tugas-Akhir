<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Notifications\Notification;
use App\Models\PengajuanSidang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\JadwalSidangNotification;
use Illuminate\Support\Str;

class DosenController extends Controller
{
   public function dashboard()
{
    $user = Auth::user();
    $dosen = $user->dosen;

    if (!$dosen) {
        return redirect()->route('login')
            ->with('error', 'Data dosen tidak ditemukan. Silakan hubungi administrator.');
    }

    // Hitung statistik
    $totalPengajuan = PengajuanSidang::where(function($query) use ($dosen) {
            $query->where('dosen_penguji_1', $dosen->id)
                  ->orWhere('dosen_penguji_2', $dosen->id);
        })
        ->whereNotNull('tanggal_ujian')
        ->count();

    $menungguPersetujuan = PengajuanSidang::where(function($query) use ($dosen) {
            $query->where(function($q) use ($dosen) {
                $q->where('dosen_penguji_1', $dosen->id)
                  ->where('approval_dosen_1', 'pending');
            })
            ->orWhere(function($q) use ($dosen) {
                $q->where('dosen_penguji_2', $dosen->id)
                  ->where('approval_dosen_2', 'pending');
            });
        })
        ->whereNotNull('tanggal_ujian')
        ->count();

    $disetujui = PengajuanSidang::where(function($query) use ($dosen) {
            $query->where(function($q) use ($dosen) {
                $q->where('dosen_penguji_1', $dosen->id)
                  ->where('approval_dosen_1', 'approved');
            })
            ->orWhere(function($q) use ($dosen) {
                $q->where('dosen_penguji_2', $dosen->id)
                  ->where('approval_dosen_2', 'approved');
            });
        })
        ->count();

    $ditolak = PengajuanSidang::where(function($query) use ($dosen) {
            $query->where(function($q) use ($dosen) {
                $q->where('dosen_penguji_1', $dosen->id)
                  ->where('approval_dosen_1', 'rejected');
            })
            ->orWhere(function($q) use ($dosen) {
                $q->where('dosen_penguji_2', $dosen->id)
                  ->where('approval_dosen_2', 'rejected');
            });
        })
        ->count();

    // Ambil semua jadwal sidang untuk kalender
    $jadwalSidang = PengajuanSidang::with(['user'])
        ->where(function($query) use ($dosen) {
            $query->where('dosen_penguji_1', $dosen->id)
                  ->orWhere('dosen_penguji_2', $dosen->id);
        })
        ->whereNotNull('tanggal_ujian')
        ->get();

    // Ambil agenda hari ini
    $agendaHariIni = PengajuanSidang::with(['user'])
        ->where(function($query) use ($dosen) {
            $query->where('dosen_penguji_1', $dosen->id)
                  ->orWhere('dosen_penguji_2', $dosen->id);
        })
        ->whereDate('tanggal_ujian', today())
        ->get();

    // Ambil pengajuan terbaru untuk dashboard (6 data terbaru)
    $recentPengajuan = PengajuanSidang::with(['user', 'dosenPenguji1', 'dosenPenguji2'])
        ->where(function($query) use ($dosen) {
            $query->where('dosen_penguji_1', $dosen->id)
                  ->orWhere('dosen_penguji_2', $dosen->id);
        })
        ->where('status', '!=', 'diajukan')
        ->whereNotNull('tanggal_ujian')
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();

    // NOTIFICATION - HAPUS DUPLICATE CODE!
    // Hanya gunakan satu method saja:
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

    return view('dosen.dashboard', compact(
        'dosen',
        'totalPengajuan',
        'menungguPersetujuan',
        'disetujui',
        'ditolak',
        'jadwalSidang',
        'agendaHariIni',
        'recentPengajuan',
        'notifications',
        'unreadCount'
    ));
}
   
 
    public function index(Request $request)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            return redirect()->route('login')
                ->with('error', 'Data dosen tidak ditemukan. Silakan hubungi administrator.');
        }

        $query = PengajuanSidang::with(['user', 'dosenPenguji1', 'dosenPenguji2'])
            ->where(function($query) use ($dosen) {
                $query->where('dosen_penguji_1', $dosen->id)
                      ->orWhere('dosen_penguji_2', $dosen->id);
            })
            ->where('status', '!=', 'diajukan')
            ->whereNotNull('tanggal_ujian');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $status = $request->status;
            $query->where(function($q) use ($dosen, $status) {
                $q->where(function($q2) use ($dosen, $status) {
                    $q2->where('dosen_penguji_1', $dosen->id)
                       ->where('approval_dosen_1', $status);
                })->orWhere(function($q2) use ($dosen, $status) {
                    $q2->where('dosen_penguji_2', $dosen->id)
                       ->where('approval_dosen_2', $status);
                });
            });
        }

        $pengajuanList = $query->orderBy('tanggal_ujian', 'asc')
            ->orderBy('waktu', 'asc')
            ->paginate(12);

        return view('dosen.dosen-index', compact(
            'dosen',
            'pengajuanList'
        ));
    }

    // ... method show, approve, reject tetap sama ...
    public function show($id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        $pengajuan = PengajuanSidang::with(['user', 'dosenPenguji1', 'dosenPenguji2'])
            ->where(function($query) use ($dosen) {
                $query->where('dosen_penguji_1', $dosen->id)
                      ->orWhere('dosen_penguji_2', $dosen->id);
            })
            ->findOrFail($id);

        $isPenguji1 = $pengajuan->dosen_penguji_1 == $dosen->id;
        $isPenguji2 = $pengajuan->dosen_penguji_2 == $dosen->id;

        return view('dosen.detail', compact('pengajuan', 'dosen', 'isPenguji1', 'isPenguji2'));
    }

    public function approve(Request $request, $id)
    {
        $user = Auth::user();
        $dosen = $user->dosen;

        if (!$dosen) {
            return redirect()->back()
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        try {
            DB::beginTransaction();

            $pengajuan = PengajuanSidang::where(function($query) use ($dosen) {
                    $query->where('dosen_penguji_1', $dosen->id)
                          ->orWhere('dosen_penguji_2', $dosen->id);
                })
                ->findOrFail($id);

            if ($pengajuan->dosen_penguji_1 == $dosen->id) {
                $pengajuan->approval_dosen_1 = 'approved';
                $pengajuan->rejection_reason_dosen_1 = null;
            }

            if ($pengajuan->dosen_penguji_2 == $dosen->id) {
                $pengajuan->approval_dosen_2 = 'approved';
                $pengajuan->rejection_reason_dosen_2 = null;
            }

            if ($pengajuan->approval_dosen_1 === 'approved' &&
                $pengajuan->approval_dosen_2 === 'approved') {
                $pengajuan->status = 'diterima';
            } else {
                $pengajuan->status = 'menunggu_persetujuan';
            }

            $pengajuan->save();
            DB::commit();

            return redirect()->back()
                ->with('success', 'Anda telah menyetujui jadwal sidang ini!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyetujui jadwal: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $user = Auth::user();
        $dosen = $user->dosen;

        try {
            DB::beginTransaction();

            $pengajuan = PengajuanSidang::where(function($query) use ($dosen) {
                    $query->where('dosen_penguji_1', $dosen->id)
                          ->orWhere('dosen_penguji_2', $dosen->id);
                })
                ->findOrFail($id);

            if ($pengajuan->dosen_penguji_1 == $dosen->id) {
                $pengajuan->approval_dosen_1 = 'rejected';
                $pengajuan->rejection_reason_dosen_1 = $request->rejection_reason;
            }

            if ($pengajuan->dosen_penguji_2 == $dosen->id) {
                $pengajuan->approval_dosen_2 = 'rejected';
                $pengajuan->rejection_reason_dosen_2 = $request->rejection_reason;
            }

            $pengajuan->status = 'ditolak';

            $pengajuan->save();
            DB::commit();

            return redirect()->back()
                ->with('success', 'Jadwal sidang telah ditolak.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menolak jadwal: ' . $e->getMessage());
        }
    }
    // ... di dalam DosenController ...

/**
 * Tandai notifikasi sebagai sudah dibaca
 */


/**
 * Tandai semua notifikasi sebagai sudah dibaca
 */
     public function markAsRead($id)
    {
        try {
            $user = Auth::user();
            
            // SELALU gunakan query manual
            $updated = DB::table('notifications')
                ->where('id', $id)
                ->where('notifiable_type', 'App\Models\User')
                ->where('notifiable_id', $user->id)
                ->update(['read_at' => now()]);
            
            return response()->json([
                'success' => $updated > 0,
                'message' => $updated > 0 ? 'Notifikasi ditandai sebagai dibaca' : 'Notifikasi tidak ditemukan'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menandai notifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca
     */
 public function markAllAsRead()
    {
        try {
            $user = Auth::user();
            
            // SELALU gunakan query manual
            $updated = DB::table('notifications')
                ->where('notifiable_type', 'App\Models\User')
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
            
            return response()->json([
                'success' => true,
                'message' => $updated . ' notifikasi ditandai sebagai dibaca'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menandai semua notifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Halaman semua notifikasi
     */
     public function notificationsIndex()
    {
        $user = Auth::user();
        
        if (!$user->dosen) {
            return redirect()->route('login')
                ->with('error', 'Data dosen tidak ditemukan.');
        }
        
        // Query manual untuk pagination
        $notifications = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        $unreadCount = DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->whereNull('read_at')
            ->count();
        
        return view('dosen.notifications', compact('notifications', 'unreadCount'));
    }

    /**
     * Helper method untuk mendapatkan notifikasi user
     */
    private function getUserNotifications($user, $limit = 20)
    {
        // Method 1: Menggunakan Notifiable trait
        if (method_exists($user, 'notifications')) {
            return $user->notifications()
                ->orderBy('created_at', 'desc')
                ->paginate($limit);
        }
        
        // Method 2: Manual query
        return DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate($limit)
            ->through(function ($notification) {
                $notification->data = json_decode($notification->data, true);
                return $notification;
            });
    }

    /**
     * Helper method untuk menghitung notifikasi belum dibaca
     */
    private function getUnreadNotificationsCount($user)
    {
        // Method 1: Menggunakan Notifiable trait
        if (method_exists($user, 'unreadNotifications')) {
            return $user->unreadNotifications()->count();
        }
        
        // Method 2: Manual query
        return DB::table('notifications')
            ->where('notifiable_type', 'App\Models\User')
            ->where('notifiable_id', $user->id)
            ->whereNull('read_at')
            ->count();
    }
/**
 * Halaman semua notifikasi
 */


/**
 * Kirim notifikasi pengajuan baru ke dosen penguji
 */
public function sendPengajuanNotification($pengajuanId)
{
    $pengajuan = PengajuanSidang::with('user')->find($pengajuanId);
    
    if (!$pengajuan) {
        return false;
    }
    
    // Kirim ke dosen penguji 1
    if ($pengajuan->dosen_penguji_1) {
        $dosen1 = Dosen::find($pengajuan->dosen_penguji_1);
        if ($dosen1 && $dosen1->user) {
            $dosen1->user->notify(new PengajuanBaruNotification($pengajuan, 'pengajuan_baru'));
        }
    }
    
    // Kirim ke dosen penguji 2
    if ($pengajuan->dosen_penguji_2) {
        $dosen2 = Dosen::find($pengajuan->dosen_penguji_2);
        if ($dosen2 && $dosen2->user) {
            $dosen2->user->notify(new PengajuanBaruNotification($pengajuan, 'pengajuan_baru'));
        }
    }
    
    return true;
}

/**
 * Kirim notifikasi jadwal sidang
 */
public function sendJadwalNotification($pengajuanId, $type = 'jadwal_baru')
    {
        $pengajuan = PengajuanSidang::with('user')->find($pengajuanId);
        
        if (!$pengajuan) {
            return false;
        }
        
        // Kirim ke dosen penguji 1
        if ($pengajuan->dosen_penguji_1) {
            $dosen1 = Dosen::find($pengajuan->dosen_penguji_1);
            if ($dosen1 && $dosen1->user) {
                $dosen1->user->notify(new JadwalSidangNotification($pengajuan, $type));
            }
        }
        
        // Kirim ke dosen penguji 2
        if ($pengajuan->dosen_penguji_2) {
            $dosen2 = Dosen::find($pengajuan->dosen_penguji_2);
            if ($dosen2 && $dosen2->user) {
                $dosen2->user->notify(new JadwalSidangNotification($pengajuan, $type));
            }
        }
        
        return true;
    }
}
