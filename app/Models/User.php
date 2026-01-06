<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nip',
        'nim',
        'email',
        'password',
        'role',
        'is_admin',
        'is_active',
        'last_login_at'
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'is_active' => 'boolean',
    'last_login_at' => 'datetime',
];
        // ============ SCOPES ============
    
    /**
     * Scope untuk filter berdasarkan role
     */
    public function scopeByRole($query, $role)
    {
        if ($role && $role !== 'all') {
            return $query->where('role', $role);
        }
        return $query;
    }
    
    /**
     * Scope untuk search
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }
        return $query;
    }


    // ===== TAMBAHKAN RELASI INI =====
    public function dosen()
    {
        return $this->hasOne(Dosen::class, 'user_id');
    }

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class);
    }

    public function pengajuanSidang()
    {
        return $this->hasMany(PengajuanSidang::class);
    }

    public function penguji1()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_penguji_1');
    }

    public function penguji2()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_penguji_2');
    }

    // Helper Methods
    public function getIdentifierAttribute()
    {
        return match ($this->role) {
            'mahasiswa' => $this->nim,
            'dosen' => $this->nip,
            'admin' => $this->email,
            default => $this->email
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }


        public function getUnreadNotificationsCount()
    {
        return $this->unreadNotifications()->count();
    }
        // Method untuk notifikasi yang belum dibaca
    public function unreadNotifications()
    {
        return $this->notifications()->whereNull('read_at');
    }

    // Alias untuk konsistensi
    public function unreadNotificationCount()
    {
        return $this->getUnreadNotificationsCount();
    }
}
