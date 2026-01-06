<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class DokumenPengajuan extends Model
{
    use HasFactory;

    protected $table = 'dokumen_pengajuans';
      protected $appends = ['url', 'formatted_size'];
    protected $fillable = [
        'pengajuan_sidang_id',
        'jenis_dokumen',
        'nama_asli',
        'nama_file',
        'path_file',
        'mime_type',
        'size',
        'extension',
        'terverifikasi',
        'catatan_verifikasi',
        'verified_at',
        'keterangan'
    ];

    protected $casts = [
        'size' => 'integer',
        'terverifikasi' => 'boolean',
        'verified_at' => 'datetime'
    ];

    // ============ RELASI ============
    public function pengajuanSidang()
    {
        return $this->belongsTo(PengajuanSidang::class);
    }

    // ============ ACCESSORS ============
    
    /**
     * Otomatis generate URL dari path_file
     */
    
   public function getUrlAttribute()
    {
        // Jika path_file kosong
        if (empty($this->path_file)) {
            return null;
        }
        
        // Jika sudah URL lengkap
        if (filter_var($this->path_file, FILTER_VALIDATE_URL)) {
            return $this->path_file;
        }
        
        // Coba generate URL dari storage
        try {
            // Cek apakah file ada di storage
            if (Storage::exists($this->path_file)) {
                return Storage::url($this->path_file);
            }
            
            // Coba dengan path public
            $publicPath = 'public/' . ltrim($this->path_file, '/');
            if (Storage::exists($publicPath)) {
                return Storage::url($publicPath);
            }
            
            // Fallback: coba dengan asset()
            return asset('storage/' . $this->path_file);
            
        } catch (\Exception $e) {
            Log::error("Error generating URL for dokumen {$this->id}: " . $e->getMessage());
            return null;
        }
    }
    /**
     * Full path di server
     */
    public function getFullPathAttribute()
    {
        if (!empty($this->path_file)) {
            return Storage::path($this->path_file);
        }
        return null;
    }
    
    /**
     * Cek apakah file ada
     */
    public function getExistsAttribute()
    {
        return !empty($this->path_file) && Storage::exists($this->path_file);
    }
    
    /**
     * Label untuk jenis dokumen
     */
    public function getJenisLabelAttribute()
    {
        $labels = [
            'draft_proposal' => 'Draft Proposal Tugas Akhir',
            'khs_100_sks' => 'KHS Keseluruhan (Min 100 SKS)',
            'khs_metodologi' => 'KHS Semester Saat Ini',
            'bimbingan_pembimbing1' => 'Logbook Bimbingan Dosen Pembimbing 1',
            'bimbingan_pembimbing2' => 'Logbook Bimbingan Dosen Pembimbing 2',
            'sertifikat_ept' => 'Sertifikat English Proficiency Test (EPRT)',
            'sidang_tingkat1' => 'Hasil Sidang Tingkat 1',
            'dokumen_tambahan' => 'Dokumen Tambahan'
        ];
        
        return $labels[$this->jenis_dokumen] ?? $this->jenis_dokumen;
    }
    
    /**
     * Format size file
     */
    public function getFormattedSizeAttribute()
    {
        $bytes = $this->size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    /**
     * Cek apakah dokumen wajib
     */
    public function getIsWajibAttribute()
    {
        $wajib = [
            'draft_proposal',
            'khs_100_sks',
            'khs_metodologi',
            'bimbingan_pembimbing1',
            'sertifikat_ept',
            'sidang_tingkat1'
        ];
        
        return in_array($this->jenis_dokumen, $wajib);
    }
    
}