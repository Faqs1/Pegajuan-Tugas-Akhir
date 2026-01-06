<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanSidang;
use Carbon\Carbon;

class TestingSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('=== MEMULAI SEEDER TESTING NOTIFIKASI ===');
        
        // 1. Buat User Dosen
        $dosenUser = User::updateOrCreate(
            ['email' => 'dosen@test.com'],
            [
                'name' => 'Dr. Ahmad, M.Kom',
                'nip' => '199012312345',
                'email' => 'dosen@test.com',
                'password' => Hash::make('password'),
                'role' => 'dosen',
                'is_admin' => false,
            ]
        );
        
        // 2. Buat Data Dosen
        $dosen = Dosen::updateOrCreate(
            ['user_id' => $dosenUser->id],
            [
                'nip' => '199012312345',
                'nama' => 'Dr. Ahmad, M.Kom',
                'email' => 'dosen@test.com',
                'lab_dosen' => 'Lab Komputer',
                'user_id' => $dosenUser->id,
            ]
        );
        
        $this->command->info('✓ User Dosen dibuat: ' . $dosenUser->name);
        
        // 3. Buat User Mahasiswa
        $mahasiswaUsers = [];
        for ($i = 1; $i <= 5; $i++) {
            $mahasiswaUser = User::updateOrCreate(
                ['email' => "mahasiswa{$i}@test.com"],
                [
                    'name' => "Mahasiswa {$i}",
                    'nim' => "120902000{$i}",
                    'email' => "mahasiswa{$i}@test.com",
                    'password' => Hash::make('password'),
                    'role' => 'mahasiswa',
                    'is_admin' => false,
                ]
            );
            $mahasiswaUsers[] = $mahasiswaUser;
        }
        
        // 4. Buat Data Pengajuan Sidang
        $pengajuans = [];
        $judulTA = [
            'Analisis Sistem Informasi',
            'Implementasi Machine Learning',
            'Sistem Monitoring IoT',
            'Analisis Big Data',
            'Pengembangan Aplikasi Mobile'
        ];
        
        for ($i = 0; $i < 5; $i++) {
            $pengajuan = PengajuanSidang::create([
                'user_id' => $mahasiswaUsers[$i]->id,
                'nim' => $mahasiswaUsers[$i]->nim,
                'judul_ta' => $judulTA[$i],
                'jenis_sidang' => $i % 2 == 0 ? 'proposal' : 'hasil',
                'lab_dosen' => 'Seigo',
                'status' => 'menunggu_persetujuan',
                'dosen_penguji_1' => $dosen->id,
                'dosen_penguji_2' => $dosen->id, // Untuk testing, sama saja
                'tanggal_ujian' => Carbon::now()->addDays($i),
                'waktu' => $i % 2 == 0 ? '10:00' : '14:00',
                'ruangan' => 'Gedung ' . chr(65 + $i) . ' - Ruang ' . (300 + $i),
                'approval_dosen_1' => 'pending',
                'approval_dosen_2' => 'pending',
                'created_at' => Carbon::now()->subDays($i),
                'updated_at' => Carbon::now()->subDays($i),
            ]);
            $pengajuans[] = $pengajuan;
        }
        
        $this->command->info('✓ 5 data pengajuan sidang dibuat');
        
        // 5. Kosongkan dan isi tabel notifications
        DB::table('notifications')->truncate();
        
        $notifications = [];
        $notificationTypes = [
            'pengajuan_baru',
            'jadwal_baru', 
            'pengingat_sidang',
            'sidang_hari_ini'
        ];
        
        for ($i = 0; $i < 10; $i++) {
            $type = $notificationTypes[$i % 4];
            $isRead = $i % 3 == 0; // 1/3 sudah dibaca
            
            $notifications[] = [
                'id' => 'test-notif-' . ($i + 1),
                'type' => $type == 'pengajuan_baru' 
                    ? 'App\Notifications\PengajuanBaruNotification'
                    : 'App\Notifications\JadwalSidangNotification',
                'notifiable_type' => 'App\Models\User',
                'notifiable_id' => $dosenUser->id,
                'data' => json_encode([
                    'type' => $type,
                    'title' => $this->getTitleByType($type),
                    'message' => $this->getMessageByType($type, $pengajuans[$i % 5]),
                    'pengajuan_id' => $pengajuans[$i % 5]->id,
                    'mahasiswa' => $mahasiswaUsers[$i % 5]->name,
                    'judul_ta' => $pengajuans[$i % 5]->judul_ta,
                    'jenis_sidang' => $pengajuans[$i % 5]->jenis_sidang,
                    'tanggal_sidang' => $pengajuans[$i % 5]->tanggal_ujian?->format('Y-m-d'),
                    'waktu_sidang' => $pengajuans[$i % 5]->waktu,
                    'ruangan' => $pengajuans[$i % 5]->ruangan,
                    'created_at' => Carbon::now()->subHours($i)->format('d M Y, H:i'),
                ]),
                'read_at' => $isRead ? Carbon::now()->subHours(1) : null,
                'created_at' => Carbon::now()->subHours($i),
                'updated_at' => Carbon::now()->subHours($i),
            ];
        }
        
        DB::table('notifications')->insert($notifications);
        
        $unreadCount = count(array_filter($notifications, fn($n) => $n['read_at'] === null));
        $this->command->info("✓ 10 notifikasi contoh dibuat ({$unreadCount} belum dibaca)");
        
        $this->command->info('=== SEEDER TESTING SELESAI ===');
        $this->command->info('Login dengan:');
        $this->command->info('  Email: dosen@test.com');
        $this->command->info('  Password: password');
        $this->command->info('  URL: /dosen/dashboard');
    }
    
    private function getTitleByType($type)
    {
        return match($type) {
            'pengajuan_baru' => 'Pengajuan Sidang Baru',
            'jadwal_baru' => 'Jadwal Sidang Baru',
            'pengingat_sidang' => 'Pengingat Sidang',
            'sidang_hari_ini' => 'Sidang Hari Ini',
            default => 'Notifikasi'
        };
    }
    
    private function getMessageByType($type, $pengajuan)
    {
        return match($type) {
            'pengajuan_baru' => "Pengajuan sidang {$pengajuan->jenis_sidang} dari mahasiswa memerlukan persetujuan Anda.",
            'jadwal_baru' => "Jadwal sidang {$pengajuan->jenis_sidang} telah ditetapkan.",
            'pengingat_sidang' => "Pengingat: Sidang {$pengajuan->jenis_sidang} akan dilaksanakan besok.",
            'sidang_hari_ini' => "Hari ini ada sidang {$pengajuan->jenis_sidang} yang harus Anda hadiri.",
            default => 'Ada pembaruan mengenai sidang.'
        };
    }
}