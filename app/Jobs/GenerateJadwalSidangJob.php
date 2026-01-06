<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\PengajuanSidang;
use App\Services\SidangScheduler;
use Illuminate\Support\Facades\Log;

class GenerateJadwalSidangJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pengajuan;

    public function __construct(PengajuanSidang $pengajuan)
    {
        $this->pengajuan = $pengajuan;
    }

    public function handle()
    {
        try {
            $scheduler = new SidangScheduler();
            $success = $scheduler->generateJadwal($this->pengajuan);
            
            if ($success) {
                Log::info('Jadwal berhasil digenerate untuk pengajuan ID: ' . $this->pengajuan->id);
                // Kirim notifikasi ke mahasiswa dan dosen
                $this->kirimNotifikasi();
            } else {
                Log::warning('Tidak ada slot tersedia untuk pengajuan ID: ' . $this->pengajuan->id);
                $this->pengajuan->update([
                    'status' => 'menunggu_jadwal',
                    'catatan_admin' => 'Menunggu slot jadwal tersedia',
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error generate jadwal: ' . $e->getMessage());
        }
    }

    private function kirimNotifikasi()
    {
        // Implement notifikasi email/WhatsApp
        // ...
    }
}