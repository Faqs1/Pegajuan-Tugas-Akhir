<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run()
    {
        // Data dosen yang akan diinsert
        $dosenData = [
            [
                'nip' => '203900',
                'nama' => 'Prof. Dr. Ir. Ahmad Sanusi, M.T.',
                'email' => 'ahmad.San@university.ac.id',
                'lab_dosen' => 'Striker',
                'bidang_keahlian' => 'Software Engineering, Data Mining',
            ],
            [
                'nip' => '20205',
                'nama' => 'Dr. Siti Aminah, S.T., M.Kom.',
                'email' => 'sitiAmn@university.ac.id',
                'lab_dosen' => 'Striker',
                'bidang_keahlian' => 'Machine Learning, Data Management',
            ],
            [
                'nip' => '202055',
                'nama' => 'Bambang Sutrisno, S.T., M.Kom.',
                'email' => 'bambangSUt@university.ac.id',
                'lab_dosen' => 'Striker',
                'bidang_keahlian' => 'Text Mining, Social Media Analytics',
            ],
            [
                'nip' => '20206',
                'nama' => 'Diana Wati, S.Kom., M.T.',
                'email' => 'dianaWati@university.ac.id',
                'lab_dosen' => 'Striker',
                'bidang_keahlian' => 'Image Processing, Computational Statistics',
            ],
            [
                'nip' => '198203042001011005',
                'nama' => 'Rizki Pratama, S.Kom., M.Kom.',
                'email' => 'rizki.pratama@university.ac.id',
                'lab_dosen' => 'Striker',
                'bidang_keahlian' => 'Linear Model, Nonparametric Regression',
            ],
            [
                'nip' => '197904052001011006',
                'nama' => 'Dr. Muhammad Rizaldi, S.T., M.Sc.',
                'email' => 'muhammad.rizaldi@university.ac.id',
                'lab_dosen' => 'Desepticon',
                'bidang_keahlian' => 'Human Computer Interaction, Budaya Organisasi',
            ],
            [
                'nip' => '198305062001022007',
                'nama' => 'Linda Sari, S.Kom., M.T.I.',
                'email' => 'linda.sari@university.ac.id',
                'lab_dosen' => 'Desepticon',
                'bidang_keahlian' => 'Arsitektur IoT, Sistem Informasi',
            ],
            [
                'nip' => '197601072001011008',
                'nama' => 'Dr. Andi Wijaya, S.Kom., M.M.S.I.',
                'email' => 'andi.wijaya@university.ac.id',
                'lab_dosen' => 'Desepticon',
                'bidang_keahlian' => 'Sistem Penunjang Keputusan, Pemodelan dan Simulasi',
            ],
            [
                'nip' => '198102082001022009',
                'nama' => 'Maya Sari, S.Kom., M.Kom.',
                'email' => 'maya.sari@university.ac.id',
                'lab_dosen' => 'Desepticon',
                'bidang_keahlian' => 'Sistem Enterprise, Intelijen Bisnis',
            ],
            [
                'nip' => '197703092001011010',
                'nama' => 'Joko Santoso, S.T., M.T.',
                'email' => 'joko.santoso@university.ac.id',
                'lab_dosen' => 'Desepticon',
                'bidang_keahlian' => 'Data Warehouse, Data Mining',
            ],
            [
                'nip' => '197801102001011011',
                'nama' => 'Dr. Eko Prasetyo, S.T., M.Eng.',
                'email' => 'eko.prasetyo@university.ac.id',
                'lab_dosen' => 'Seigo',
                'bidang_keahlian' => 'Sistem Operasi, Arsitektur Komputer',
            ],
            [
                'nip' => '198402112001022012',
                'nama' => 'Rina Melati, S.T., M.T.',
                'email' => 'rina.melati@university.ac.id',
                'lab_dosen' => 'Seigo',
                'bidang_keahlian' => 'Jaringan Komputer, Management Information System',
            ],
            [
                'nip' => '197501122001011013',
                'nama' => 'Prof. Dr. Ir. H. Sutarman, M.Sc.',
                'email' => 'sutarman@university.ac.id',
                'lab_dosen' => 'Seigo',
                'bidang_keahlian' => 'Enterprise Architecture, IT Risk Management',
            ],
            [
                'nip' => '198203132001011014',
                'nama' => 'Drs. Wahyu Hidayat, M.Kom.',
                'email' => 'wahyu.hidayat@university.ac.id',
                'lab_dosen' => 'Seigo',
                'bidang_keahlian' => 'IT Service Management, Dynamic Programming',
            ],
            [
                'nip' => '197904142001022015',
                'nama' => 'Fitriani, S.Si., M.Kom.',
                'email' => 'fitriani@university.ac.id',
                'lab_dosen' => 'Seigo',
                'bidang_keahlian' => 'Machine Learning, Social Computing',
            ],
        ];

        // Loop untuk membuat user dan dosen
        foreach ($dosenData as $data) {
            // Buat user terlebih dahulu
            $userId = DB::table('users')->insertGetId([
                'name' => $data['nama'],
                'email' => $data['email'],
                'nip' => $data['nip'],
                'password' => Hash::make('password123'),
                'role' => 'dosen',
                'is_admin' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Buat data dosen
            DB::table('dosens')->insert([
                'user_id' => $userId,
                'nip' => $data['nip'],
                'nama' => $data['nama'],
                'email' => $data['email'],
                'lab_dosen' => $data['lab_dosen'],
                'bidang_keahlian' => $data['bidang_keahlian'],
                'rejection_reason' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeder dosen berhasil! Total: ' . count($dosenData) . ' dosen');
    }
}