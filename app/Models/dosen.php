<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable; 

class Dosen extends Model
{
    use Notifiable;
    use HasFactory;
    protected $table ='dosens';
    protected $fillable=[
        'nip',
        'nama',
        'email',
        'lab_dosen',
        'user_id',
    ];
    //   protected $casts = [
    //     'created_at' => 'datetime',
    //     'updated_at' => 'datetime',
    // ];

      public function user()
    {
        return $this->belongsTo(User::class);
    }
   
    public function pengajuanSebagaiPembimbing1()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_pem1', 'nama');
    }

    public function pengajuanSebagaiPembimbing2()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_pem2', 'nama');
    }
    /**
     * Pengajuan dimana dosen ini sebagai penguji 1
     */
    public function pengajuanSebagaiPenguji1()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_penguji_1');
    }

    /**
     * Pengajuan dimana dosen ini sebagai penguji 2
     */
    public function pengajuanSebagaiPenguji2()
    {
        return $this->hasMany(PengajuanSidang::class, 'dosen_penguji_2');
    }

    /**
     * Semua pengajuan dimana dosen ini terlibat sebagai penguji
     */
    public function allPengajuan()
    {
        return PengajuanSidang::where(function($query) {
            $query->where('dosen_penguji_1', $this->id)
                  ->orWhere('dosen_penguji_2', $this->id);
        })->get();
    }

    /**
     * Cek apakah dosen ini adalah penguji 1 di pengajuan tertentu
     */
    public function isPenguji1($pengajuanId)
    {
        return PengajuanSidang::where('id', $pengajuanId)
            ->where('dosen_penguji_1', $this->id)
            ->exists();
    }

    /**
     * Cek apakah dosen ini adalah penguji 2 di pengajuan tertentu
     */
    public function isPenguji2($pengajuanId)
    {
        return PengajuanSidang::where('id', $pengajuanId)
            ->where('dosen_penguji_2', $this->id)
            ->exists();
    }
}


