<?php
// app/Models/PengajuanSidang.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSidang extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_sidangs';

    protected $fillable = [
        'user_id',
        'jenis_sidang', // tambah ini
        'nim',
        'judul_ta',
        'abstrak',
        'latar_belakang',
        'metode_penelitian',
        'lab',
        'dosen_pem1',       // NAMA dosen
  // ID dosen
    'dosen_pem2',       // NAMA dosen
    
        'bidang_penelitian',
        'tanggal_ujian',
        'waktu_mulai',
        'waktu_selesai',
        'ruangan',
        'dosen_penguji_1',
        'dosen_penguji_2',
        'bidang_keahlian',
        'bidang_penelitian',
        'status',
        'approval_dosen_1',
        'approval_dosen_2',
        'rejection_reason_dosen_1',
        'rejection_reason_dosen_2',
        'dokumen_path'
    ];

    protected $casts = [
        'tanggal_ujian' => 'date',
         'bidang_penelitian' => 'array',
         'dokumen_path'=>'array',
        'waktu_mulai' => 'datetime:H:i',
        'waktu_selesai' => 'datetime:H:i',
    ];

    // Constants untuk jenis sidang
    const JENIS_SIDANG = [
        'proposal' => 'Sidang Proposal',
        'hasil' => 'Sidang Hasil'
    ];

    const STATUSES = [
        'diajukan' => 'Baru',
        'menunggu_persetujuan' => ' Menunggu Persetujuan Dosen',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak Admin',
        'rejected_penguji_1' => 'Ditolak Penguji 1',
        'rejected_penguji_2' => 'Ditolak Penguji 2',
        'selesai' => 'Selesai',
        'arsip' => 'Diarsipkan'
    ];
      /**
     * Accessor untuk jenis sidang label
     */
    public function getJenisSidangLabelAttribute()
    {
        return self::JENIS_SIDANG[$this->jenis_sidang] ?? 'Unknown';
    }
    
    /**
     * Accessor untuk status text
     */
  public function dokumen()
    {
        return $this->hasMany(DokumenPengajuan::class, 'pengajuan_sidang_id');
    }
//================= PART BIDANG PENELITIAN =====================
    public function getBidangPenelitianArrayAttribute()
    {
        if (is_array($this->bidang_penelitian)) {
            return $this->bidang_penelitian;
        }
        
        return json_decode($this->bidang_penelitian,true)??[];
    }
    public function getBidangPenelitianNamesAttribute()
    {
        $bidang_penelitian =$this->bidang_penelitian_array;
        if(empty($bidang_penelitian)){
            return [];
        }
        // return BidangPenelitian::WhereIn('id',$bidang_penelitian)
        // ->pluck('nama')
        // ->toArray();
    }
    public function isAllDocumentsUploaded()
    {
        if ($this->jenis_sidang !== 'proposal') {
            return true;
        }

        $requiredDocs = [
            'draft_proposal',
            'khs_100_sks',
            'khs_metodologi',
            'bimbingan_pembimbing1',
            'sertifikat_ept',
            'sidang_tingkat1'
        ];

        foreach ($requiredDocs as $doc) {
            if (!$this->dokumen()->where('jenis_dokumen', $doc)->exists()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Generate dokumen path
     */
    //================ PART OF DOCUMENT =================
    public function generateDokumenPath()
    {
        if (!$this->dokumen_path) {
            $path = 'pengajuan/' . $this->user->nim . '/' . $this->jenis_sidang . '/' . $this->id;
            $this->update(['dokumen_path' => $path]);
        }
        
        return $this->dokumen_path;
    }
    
    // Method untuk menandai sebagai arsip (lama)
    public function markAsArchive()
    {
        $this->update(['status' => 'arsip']);
        return $this;
    }

    // Scope untuk hanya mengambil yang aktif
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['arsip', 'selesai', 'ditolak']);
    }

  



    /**
     * Cek apakah bisa mengajukan sidang hasil
     */
    public static function canSubmitHasil($userId)
    {
        // Cari pengajuan proposal yang sudah disetujui
        $proposalDisetujui = self::where('user_id', $userId)
            ->where('jenis_sidang', 'proposal')
            ->where('status', 'diterima')
            ->exists();

        // Cek apakah sudah ada pengajuan hasil yang aktif
        $hasilAktif = self::where('user_id', $userId)
            ->where('jenis_sidang', 'hasil')
            ->whereIn('status', ['diajukan', 'menunggu_persetujuan', 'diterima'])
            ->exists();

        return $proposalDisetujui && !$hasilAktif;
    }

    /**
     * Cek apakah bisa mengajukan sidang proposal
     */
    public static function canSubmitProposal($userId)
    {
        return !self::where('user_id', $userId)
            ->where('jenis_sidang', 'proposal')
            ->whereIn('status', ['diajukan', 'menunggu_persetujuan', 'diterima'])
            ->exists();
    }

    /**
     * Get pengajuan proposal yang disetujui
     */
    public static function getProposalDisetujui($userId)
    {
        return self::where('user_id', $userId)
            ->where('jenis_sidang', 'proposal')
            ->where('status', 'diterima')
            ->first();
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Dosen Penguji
    public function dosenPenguji1()
    {
        return $this->belongsTo(Dosen::class, 'dosen_penguji_1');
    }

    public function dosenPenguji2()
    {
        return $this->belongsTo(Dosen::class, 'dosen_penguji_2');
    }

    /**
     * Cek apakah kedua dosen sudah approve
     */
    public function isBothApproved()
    {
        return $this->approval_dosen_1 === 'approved' &&
            $this->approval_dosen_2 === 'approved';
    }

    /**
     * Cek apakah ada dosen yang reject
     */
    public function isRejected()
    {
        return in_array($this->status, ['ditolak', 'rejected_penguji_1', 'rejected_penguji_2']);
    }

    /**
     * Cek apakah status ditolak dosen
     */
    public function isRejectedByDosen()
    {
        return in_array($this->status, ['rejected_penguji_1', 'rejected_penguji_2']);
    }

    /**
     * Cek apakah status ditolak admin
     */
    public function isRejectedByAdmin()
    {
        return $this->status === 'ditolak';
    }


    /**
     * Get status badge class
     */
    //=============STATUS BADGES=====================================
    public function getStatusBadgeClass()
    {
        return match ($this->status) {
            'diajukan' => 'bg-yellow-100 text-yellow-800',
            'menunggu_persetujuan' => 'bg-blue-100 text-blue-800',
            'diterima' => 'bg-green-100 text-green-800',
             'ditolak' => 'bg-red-100 text-red-800',
            'rejected_penguji_1' => 'bg-red-100 text-red-800', // PERBAIKAN
            'rejected_penguji_2' => 'bg-red-100 text-red-800', // PERBAIKAN
            'selesai' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get approval status badge class
     */
    public function getApprovalBadgeClass($approval)
    {
        return match ($approval) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
  
    public function isUnplotted()
    {
        return $this->status === 'diajukan';
    }
    public function isPlotted()
    {
        return in_array($this->status, ['menunggu_persetujuan', 'diterima']);
    }
    /**
     * Relasi ke dosen pembimbing
     */
    public function pembimbing1()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pem1', 'nama');
    }

    public function pembimbing2()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pem2', 'nama');
        
    }
   
      public function getDokumen($jenis)
    {
        return $this->dokumen()->where('jenis_dokumen', $jenis)->first();
    }
    public function getDosenPem1NamaAttribute()
{
    // Jika sudah ada nama dosen, gunakan itu
    if (!empty($this->dosen_pem1)) {
        return $this->dosen_pem1;
    }
    
    // Jika ada ID, cari nama dari tabel dosens
    if ($this->dosen_pem1_id) {
        $dosen = Dosen::find($this->dosen_pem1);
        return $dosen ? $dosen->nama : 'Belum ditentukan';
    }
    
    return 'Belum ditentukan';
}

public function getDosenPem2NamaAttribute()
{
    // Jika sudah ada nama dosen, gunakan itu
    if (!empty($this->dosen_pem2)) {
        return $this->dosen_pem2;
    }
    
    // Jika ada ID, cari nama dari tabel dosens
    if ($this->dosen_pem2_id) {
        $dosen = Dosen::find($this->dosen_pem2);
        return $dosen ? $dosen->nama : null;
    }
    
    return null;
}

    // Accessor untuk dokumen proposal
    public function getDokumenProposalAttribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'draft_proposal')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasProposalAttribute()
    {
        return $this->getDokumenProposalAttribute();
    }

    // Accessor untuk KHS 100 SKS
    public function getDokumenKhs100SksAttribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'khs_100_sks')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasKhs100SksAttribute()
    {
        return $this->getDokumenKhs100SksAttribute();
    }

    // Accessor untuk KHS Metodologi
    public function getDokumenKhsMetodologiAttribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'khs_metodologi')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasKhsMetodologiAttribute()
    {
        return $this->getDokumenKhsMetodologiAttribute();
    }

    // Accessor untuk logbook bimbingan 1
    public function getDokumenLogbookBimbingan1Attribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'bimbingan_pembimbing1')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasLogbookBimbingan1Attribute()
    {
        return $this->getDokumenLogbookBimbingan1Attribute();
    }

    // Accessor untuk logbook bimbingan 2
    public function getDokumenLogbookBimbingan2Attribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'bimbingan_pembimbing2')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasLogbookBimbingan2Attribute()
    {
        return $this->getDokumenLogbookBimbingan2Attribute();
    }

    // Accessor untuk sertifikat EPT
    public function getDokumenSertifikatEptAttribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'sertifikat_ept')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasSertifikatEptAttribute()
    {
        return $this->getDokumenSertifikatEptAttribute();
    }

    // Accessor untuk sidang tingkat 1
    public function getDokumenSidangTingkat1Attribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'sidang_tingkat1')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasSidangTingkat1Attribute()
    {
        return $this->getDokumenSidangTingkat1Attribute();
    }

    // Accessor untuk dokumen tambahan
    public function getDokumenTambahanAttribute()
    {
        $dokumen = $this->dokumen()
            ->where('jenis_dokumen', 'dokumen_tambahan')
            ->first();
        return $dokumen ? $dokumen->path_file : null;
    }

    public function getBerkasTambahanAttribute()
    {
        return $this->getDokumenTambahanAttribute();
    }

    // ============ METHODS UNTUK KELENGKAPAN DOKUMEN ============

    // Hitung jumlah dokumen yang sudah diupload
    public function getJumlahDokumenAttribute()
    {
        return $this->dokumen()->count();
    }

    // Cek apakah dokumen lengkap (sesuai kebutuhan)
    public function getDokumenLengkapAttribute()
    {
        // Dokumen wajib yang harus ada
        $dokumenWajib = [
            'draft_proposal',
            'khs_100_sks',
            'khs_metodologi',
            'sertifikat_ept',
            'sidang_tingkat1'
        ];

        foreach ($dokumenWajib as $jenis) {
            if (!$this->dokumen()->where('jenis_dokumen', $jenis)->exists()) {
                return false;
            }
        }

        return true;
    }

    // ============ ACCESSOR LAINNYA ============

    public function getStatusTextAttribute()
    {
        $statuses = [
            'diajukan' => 'Menunggu Verifikasi',
            'menunggu_persetujuan' => 'Menunggu Persetujuan Dosen',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'rejected_penguji_1' => 'Ditolak Penguji 1',
            'rejected_penguji_2' => 'Ditolak Penguji 2',
            'selesai' => 'Selesai',
            'arsip' => 'Arsip'
        ];

        return $statuses[$this->status] ?? $this->status;
    }
    public function getStatusIconAttribute()
    {
        return match($this->status) {
            'diajukan' => 'clock',
            'menunggu_persetujuan' => 'user-check',
            'diterima' => 'check-circle',
            'ditolak' => 'x-circle',
            'rejected_penguji_1', 'rejected_penguji_2' => 'user-x', // PERBAIKAN
            default => 'help-circle'
        };
    }
}


