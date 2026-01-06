<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class JadwalSidangNotification extends Notification
{
    use Queueable;

    public $pengajuan;
    public $type;

    public function __construct($pengajuan, $type = 'jadwal_baru')
    {
        $this->pengajuan = $pengajuan;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database']; // Hanya simpan di database
    }

    public function toDatabase($notifiable)
    {
        $tanggal = \Carbon\Carbon::parse($this->pengajuan->tanggal_ujian)->translatedFormat('d F Y');
        $waktu = $this->pengajuan->waktu ? \Carbon\Carbon::parse($this->pengajuan->waktu)->format('H:i') : '-';
        
        $title = $this->type === 'reschedule' ? 'Jadwal Sidang Diubah' : 'Jadwal Sidang Baru';
        $message = "Anda ditugaskan sebagai penguji untuk sidang {$this->pengajuan->jenis_sidang} mahasiswa {$this->pengajuan->user->name}";
        
        return [
            'title' => $title,
            'message' => $message,
            'type' => $this->type,
            'pengajuan_id' => $this->pengajuan->id,
            'mahasiswa' => $this->pengajuan->user->name,
            'nim' => $this->pengajuan->user->nim,
            'judul' => $this->pengajuan->judul_ta,
            'tanggal_sidang' => $this->pengajuan->tanggal_ujian,
            'waktu_mulai' => $waktu,
            'ruangan' => $this->pengajuan->ruangan,
            'jenis_sidang' => $this->pengajuan->jenis_sidang,
            'icon' => 'calendar',
            'color' => $this->type === 'reschedule' ? 'orange' : 'blue'
        ];
    }
}