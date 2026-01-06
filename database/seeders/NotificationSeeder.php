<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Dosen;
use App\Models\PengajuanSidang;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   
        public function run(): void
    {
        // Cari user dosen
        $dosenUser = User::where('role', 'dosen')->first();
        
        if (!$dosenUser) {
            $this->command->error('Tidak ada user dosen ditemukan. Jalankan UserSeeder terlebih dahulu.');
            return;
        }
        
        $this->command->info('Membuat data notifikasi untuk: ' . $dosenUser->name);
        
        // Kosongkan tabel notifications
        DB::table('notifications')->truncate();
        
        // Data notifikasi contoh
        $notifications = [
            // Notifikasi pengajuan baru
            [
                'id' => '11111111-1111-1111-1111-111111111111',
                'type' => 'App\Notifications\PengajuanBaruNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => 'pengajuan_baru',
                    'title' => 'Pengajuan Sidang Baru',
                    'message' => 'Pengajuan sidang proposal dari Mahasiswa 1 memerlukan persetujuan Anda.',
                    'pengajuan_id' => 1,
                    'mahasiswa' => 'Mahasiswa 1',
                    'judul_ta' => 'Analisis Sistem Informasi',
                    'jenis_sidang' => 'proposal',
                    'created_at' => Carbon::now()->subHours(2)->format('d M Y, H:i'),
                ]),
                'read_at' => null, // Belum dibaca
                'created_at' => Carbon::now()->subHours(2),
                'updated_at' => Carbon::now()->subHours(2),
            ],
            [
                'id' => '22222222-2222-2222-2222-222222222222',
                'type' => 'App\Notifications\PengajuanBaruNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => 'pengajuan_baru',
                    'title' => 'Pengajuan Sidang Baru',
                    'message' => 'Pengajuan sidang hasil dari Mahasiswa 2 memerlukan persetujuan Anda.',
                    'pengajuan_id' => 2,
                    'mahasiswa' => 'Mahasiswa 2',
                    'judul_ta' => 'Implementasi Machine Learning',
                    'jenis_sidang' => 'hasil',
                    'created_at' => Carbon::now()->subHours(1)->format('d M Y, H:i'),
                ]),
                'read_at' => null, // Belum dibaca
                'created_at' => Carbon::now()->subHours(1),
                'updated_at' => Carbon::now()->subHours(1),
            ],
            // Notifikasi jadwal baru
            [
                'id' => '33333333-3333-3333-3333-333333333333',
                'type' => 'App\Notifications\JadwalSidangNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => 'jadwal_baru',
                    'title' => 'Jadwal Sidang Baru',
                    'message' => 'Jadwal sidang proposal untuk Mahasiswa 3 telah ditetapkan.',
                    'pengajuan_id' => 3,
                    'mahasiswa' => 'Mahasiswa 3',
                    'judul_ta' => 'Sistem Monitoring IoT',
                    'jenis_sidang' => 'proposal',
                    'tanggal_sidang' => Carbon::now()->addDays(5)->format('Y-m-d'),
                    'waktu_sidang' => '10:00',
                    'ruangan' => 'Gedung A - Ruang 301',
                    'created_at' => Carbon::now()->subDays(1)->format('d M Y, H:i'),
                ]),
                'read_at' => Carbon::now()->subHours(12), // Sudah dibaca
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subHours(12),
            ],
            // Notifikasi pengingat
            [
                'id' => '44444444-4444-4444-4444-444444444444',
                'type' => 'App\Notifications\JadwalSidangNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => 'pengingat_sidang',
                    'title' => 'Pengingat Sidang',
                    'message' => 'Pengingat: Sidang proposal akan dilaksanakan besok.',
                    'pengajuan_id' => 4,
                    'mahasiswa' => 'Mahasiswa 4',
                    'judul_ta' => 'Analisis Big Data',
                    'jenis_sidang' => 'proposal',
                    'tanggal_sidang' => Carbon::now()->addDays(1)->format('Y-m-d'),
                    'waktu_sidang' => '13:30',
                    'ruangan' => 'Gedung B - Lab Komputer 1',
                    'created_at' => Carbon::now()->subHours(6)->format('d M Y, H:i'),
                ]),
                'read_at' => null, // Belum dibaca
                'created_at' => Carbon::now()->subHours(6),
                'updated_at' => Carbon::now()->subHours(6),
            ],
            // Notifikasi sidang hari ini
            [
                'id' => '55555555-5555-5555-5555-555555555555',
                'type' => 'App\Notifications\JadwalSidangNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => 'sidang_hari_ini',
                    'title' => 'Sidang Hari Ini',
                    'message' => 'Hari ini ada sidang hasil yang harus Anda hadiri.',
                    'pengajuan_id' => 5,
                    'mahasiswa' => 'Mahasiswa 5',
                    'judul_ta' => 'Pengembangan Aplikasi Mobile',
                    'jenis_sidang' => 'hasil',
                    'tanggal_sidang' => Carbon::today()->format('Y-m-d'),
                    'waktu_sidang' => '14:00',
                    'ruangan' => 'Gedung C - Ruang 202',
                    'created_at' => Carbon::now()->subHours(3)->format('d M Y, H:i'),
                ]),
                'read_at' => null, // Belum dibaca
                'created_at' => Carbon::now()->subHours(3),
                'updated_at' => Carbon::now()->subHours(3),
            ],
        ];
        
        // Insert data
        DB::table('notifications')->insert($notifications);
        
        $this->command->info('Berhasil membuat ' . count($notifications) . ' notifikasi contoh.');
        $this->command->info('Notifikasi belum dibaca: 3 dari 5');
    }
    }

