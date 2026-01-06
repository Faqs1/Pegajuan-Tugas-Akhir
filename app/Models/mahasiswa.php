<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';
    
    protected $fillable = [
        'user_id',  // Pastikan ini ada
        'nim',
        'nama',
        'email',
        'prodi',
        'angkatan',
        'no_hp',
        'alamat'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}