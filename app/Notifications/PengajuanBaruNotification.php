<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class PengajuanBaruNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $pengajuan;
    protected $type;

    public function __construct($pengajuan, $type = 'pengajuan_baru')
    {
        $this->pengajuan = $pengajuan;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => $this->type,
            'title' => 'Pengajuan Sidang Baru',
            'message' => "Pengajuan sidang {$this->pengajuan->jenis_sidang} dari mahasiswa {$this->pengajuan->user->name} memerlukan persetujuan Anda.",
            'pengajuan_id' => $this->pengajuan->id,
            'mahasiswa_name' => $this->pengajuan->user->name,
            'judul_ta' => $this->pengajuan->judul_ta,
            'jenis_sidang' => $this->pengajuan->jenis_sidang,
            'created_at' => now()->format('d M Y, H:i'),
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => $this->type,
            'title' => 'Pengajuan Sidang Baru',
            'message' => "Pengajuan sidang {$this->pengajuan->jenis_sidang} dari mahasiswa {$this->pengajuan->user->name} memerlukan persetujuan Anda.",
            'pengajuan_id' => $this->pengajuan->id,
        ];
    }
}