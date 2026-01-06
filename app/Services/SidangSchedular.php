<?php

namespace App\Services;

use App\Models\PengajuanSidang;
use App\Models\Dosen;
use App\Models\Ruangan;
use App\Models\JadwalSidang;
use Carbon\Carbon;

class SidangScheduler
{
    private $periodeMulai;
    private $periodeSelesai;
    private $durasiSidang = 90; // menit
    private $jedaAntarSidang = 30; // menit
    
        private $ruangans = [
        'R-301' => 'Ruang Sidang 301',
        'R-302' => 'Ruang Sidang 302',
        'R-303' => 'Ruang Sidang 303',
        'LAB-AI' => 'Lab Kecerdasan Buatan',
        'LAB-RPL' => 'Lab Rekayasa Perangkat Lunak',
    ];
    public function generateJadwal(PengajuanSidang $pengajuan)
    {
        // 1. Set periode sidang (contoh: 2 minggu ke depan)
        $this->setPeriode();
        
        // 2. Cari dosen penguji berdasarkan kesamaan bidang
        $dosenPenguji = $this->cariDosenPenguji($pengajuan);
        
        // 3. Cari slot waktu yang available
        $slot = $this->cariSlotWaktu($pengajuan, $dosenPenguji);
        
        if (!$slot) {
            return false; // Tidak ada slot tersedia
        }
        
        // 4. Simpan jadwal
        $pengajuan->update([
            'tanggal_ujian' => $slot['tanggal'],
            'waktu_mulai' => $slot['waktu_mulai'],
            'waktu_selesai' => $slot['waktu_selesai'],
            'ruangan_id' => $slot['ruangan']->id,
            'dosen_penguji_1' => $dosenPenguji['penguji1']->id,
            'dosen_penguji_2'=> $dosenPenguji['penguji2']->id,
            'status' => 'dijadwalkan',
        ]);
                return [
            'success' => true,
            'message' => 'Jadwal berhasil digenerate',
            'data' => [
                'tanggal' => $slot['tanggal']->format('Y-m-d'),
                'waktu' => $slot['waktu_mulai']->format('H:i'),
                'ruangan' => $slot['ruangan_nama'],
                'penguji1' => $dosenPenguji['penguji1']->nama,
                'penguji2' => $dosenPenguji['penguji2']->nama,
            ]
        ];
    }
    
    private function setPeriode()
    {
        $this->periodeMulai = Carbon::now()->addDays(7)->startOfWeek(); // Senin minggu depan
        $this->periodeSelesai = $this->periodeMulai->copy()->addWeeks(2); // 2 minggu
    }
    
    private function cariDosenPenguji(PengajuanSidang $pengajuan)
    {
        // Ambil bidang penelitian pengajuan
        $bidangIds = $pengajuan->bidang_penelitian_array;
        
        // Cari dosen dengan bidang yang sesuai
        $dosenTersedia = Dosen::whereHas('bidangPenelitian', function($query) use ($bidangIds) {
                $query->whereIn('bidang_penelitian.id', $bidangIds);
            })
            ->where('id', '!=', $pengajuan->dosen_pembimbing_1_id)
            ->where('id', '!=', $pengajuan->dosen_pembimbing_2_id)
            ->where('status_aktif', true)
            ->inRandomOrder()
            ->take(10)
            ->get();
        
        if ($dosenTersedia->count() < 2) {
            // Jika tidak cukup, ambil dosen acak
            $dosenTersedia = Dosen::where('status_aktif', true)
                ->where('id', '!=', $pengajuan->dosen_pembimbing_1_id)
                ->where('id', '!=', $pengajuan->dosen_pembimbing_2_id)
                ->inRandomOrder()
                ->take(10)
                ->get();
        }
        
        // Pilih 2 dosen yang berbeda
        $penguji1 = $dosenTersedia->first();
        $penguji2 = $dosenTersedia->where('id', '!=', $penguji1->id)->first();
        
        return [
            'penguji1' => $penguji1,
            'penguji2' => $penguji2,
        ];
    }
    
    private function cariSlotWaktu(PengajuanSidang $pengajuan, $dosenPenguji)
    {
        $jamSidang = ['08:00', '10:00', '13:00', '15:00']; // Jam sidang yang mungkin
        
        // Coba setiap hari dalam periode
        for ($date = $this->periodeMulai->copy(); $date <= $this->periodeSelesai; $date->addDay()) {
            // Lewati weekend
            if ($date->isWeekend()) {
                continue;
            }
            
            foreach ($jamSidang as $jam) {
                $waktuMulai = Carbon::parse($date->format('Y-m-d') . ' ' . $jam);
                $waktuSelesai = $waktuMulai->copy()->addMinutes($this->durasiSidang);
                
                // Cek ketersediaan ruangan
                $ruanganTersedia = $this->cekRuanganTersedia($date, $waktuMulai, $waktuSelesai);
                
                if ($ruanganTersedia) {
                    // Cek ketersediaan dosen
                    if ($this->cekDosenTersedia($dosenPenguji['penguji1'], $date, $waktuMulai, $waktuSelesai) &&
                        $this->cekDosenTersedia($dosenPenguji['penguji2'], $date, $waktuMulai, $waktuSelesai) &&
                        $this->cekDosenTersedia($pengajuan->dosen_pembimbing_1_id, $date, $waktuMulai, $waktuSelesai)) {
                        
                        return [
                            'tanggal' => $date,
                            'waktu_mulai' => $waktuMulai,
                            'waktu_selesai' => $waktuSelesai,
                            'ruangan' => $ruanganTersedia,
                        ];
                    }
                }
            }
        }
        
        return null;
    }
    
  private function cekRuanganTersedia($tanggal, $waktuMulai, $waktuSelesai)
    {
        // Ambil semua ruangan
        $ruangans = Ruangan::where('status', 'aktif')->get();
        
        foreach ($ruangans as $ruangan) {
            // Cek apakah ruangan sudah ada jadwal di waktu tersebut
            $jadwalKonflik = PengajuanSidang::where('ruangan_id', $ruangan->id)
                ->where('tanggal_ujian', $tanggal->format('Y-m-d'))
                ->where(function($query) use ($waktuMulai, $waktuSelesai) {
                    $query->where(function($q) use ($waktuMulai, $waktuSelesai) {
                            $q->where('waktu_mulai', '<', $waktuSelesai)
                              ->where('waktu_selesai', '>', $waktuMulai);
                        });
                })
                ->exists();
            
            if (!$jadwalKonflik) {
                return $ruangan;
            }
        }
        
        return null;
    }
    
    private function cekDosenTersedia($dosen, $tanggal, $waktuMulai, $waktuSelesai)
    {
        if (!$dosen) return true;
        
        // Cek apakah dosen sudah ada jadwal di waktu tersebut
        $jadwalKonflik = PengajuanSidang::where(function($query) use ($dosen) {
                $query->where('dosen_penguji_1', $dosen->id ?? $dosen)
                      ->orWhere('dosen_penguji_2', $dosen->id ?? $dosen)
                      ->orWhere('dosen_pem1', $dosen->id ?? $dosen)
                      ->orWhere('dosen_pem2', $dosen->id ?? $dosen);
            })
            ->where('tanggal_ujian', $tanggal)
            ->where(function($query) use ($waktuMulai, $waktuSelesai) {
                $query->whereBetween('waktu_mulai', [$waktuMulai, $waktuSelesai])
                      ->orWhereBetween('waktu_selesai', [$waktuMulai, $waktuSelesai]);
            })
            ->exists();
        
        return !$jadwalKonflik;
    }
}