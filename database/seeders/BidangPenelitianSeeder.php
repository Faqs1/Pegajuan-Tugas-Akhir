<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BidangPenelitianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bidangPenelitian = [
            [
                'nama' => 'Software Engineering',
                'deskripsi' => 'Rekayasa perangkat lunak mencakup pengembangan, pemeliharaan, dan manajemen sistem perangkat lunak.'
            ],
            [
                'nama' => 'Data Mining',
                'deskripsi' => 'Proses penemuan pola dan pengetahuan dari data dalam jumlah besar.'
            ],
            [
                'nama' => 'Data Management',
                'deskripsi' => 'Pengelolaan data mencakup pengumpulan, penyimpanan, dan penggunaan data secara efisien.'
            ],
            [
                'nama' => 'Text Mining',
                'deskripsi' => 'Ekstraksi informasi dan pengetahuan dari data teks yang tidak terstruktur.'
            ],
            [
                'nama' => 'Machine Learning',
                'deskripsi' => 'Pengembangan algoritma yang memungkinkan komputer belajar dari data dan membuat prediksi.'
            ],
            [
                'nama' => 'Social Media Analytics',
                'deskripsi' => 'Analisis data dari media sosial untuk memahami perilaku, tren, dan pola pengguna.'
            ],
            [
                'nama' => 'Image Processing',
                'deskripsi' => 'Pengolahan dan analisis gambar digital untuk ekstraksi informasi.'
            ],
            [
                'nama' => 'Computational Statistics',
                'deskripsi' => 'Penerapan teknik komputasi untuk analisis statistik.'
            ],
            [
                'nama' => 'Linear Model',
                'deskripsi' => 'Model statistik yang menggunakan hubungan linier antara variabel dependen dan independen.'
            ],
            [
                'nama' => 'Nonparametric Regression',
                'deskripsi' => 'Teknik regresi yang tidak membuat asumsi tentang bentuk fungsional hubungan antar variabel.'
            ],
            [
                'nama' => 'Human Computer Interaction',
                'deskripsi' => 'Studi tentang interaksi antara manusia dan komputer, dengan fokus pada desain antarmuka pengguna.'
            ],
            [
                'nama' => 'Budaya Organisasi',
                'deskripsi' => 'Studi tentang nilai, kepercayaan, dan norma yang membentuk perilaku dalam organisasi.'
            ],
            [
                'nama' => 'Arsitektur IoT',
                'deskripsi' => 'Desain dan struktur sistem Internet of Things termasuk perangkat, jaringan, dan platform.'
            ],
            [
                'nama' => 'Sistem Informasi',
                'deskripsi' => 'Sistem yang mengumpulkan, memproses, menyimpan, dan mendistribusikan informasi dalam organisasi.'
            ],
            [
                'nama' => 'Sistem Penunjang Keputusan',
                'deskripsi' => 'Sistem komputer yang mendukung proses pengambilan keputusan bisnis dan organisasi.'
            ],
            [
                'nama' => 'Pemodelan dan Simulasi',
                'deskripsi' => 'Pembuatan model matematika dan simulasi sistem untuk analisis dan prediksi.'
            ],
            [
                'nama' => 'Sistem Enterprise',
                'deskripsi' => 'Sistem perangkat lunak terintegrasi yang mendukung operasi dan proses bisnis dalam organisasi besar.'
            ],
            [
                'nama' => 'Intelijen Bisnis',
                'deskripsi' => 'Teknologi dan strategi untuk analisis data bisnis untuk mendukung pengambilan keputusan.'
            ],
            [
                'nama' => 'Data Warehouse',
                'deskripsi' => 'Repositori terpusat data terintegrasi dari berbagai sumber untuk pelaporan dan analisis.'
            ],
            [
                'nama' => 'Sistem Operasi',
                'deskripsi' => 'Perangkat lunak sistem yang mengelola sumber daya komputer dan menyediakan layanan untuk program aplikasi.'
            ],
            [
                'nama' => 'Arsitektur Komputer',
                'deskripsi' => 'Desain dan organisasi sistem komputer, termasuk prosesor, memori, dan perangkat input/output.'
            ],
            [
                'nama' => 'Jaringan Komputer',
                'deskripsi' => 'Studi tentang komunikasi dan koneksi antar sistem komputer.'
            ],
            [
                'nama' => 'Management Information System',
                'deskripsi' => 'Sistem yang menyediakan informasi untuk mendukung operasi, manajemen, dan pengambilan keputusan.'
            ],
            [
                'nama' => 'Enterprise Architecture',
                'deskripsi' => 'Kerangka kerja untuk menyelaraskan strategi bisnis dengan teknologi informasi.'
            ],
            [
                'nama' => 'IT Risk Management',
                'deskripsi' => 'Identifikasi, penilaian, dan pengendalian risiko terkait teknologi informasi.'
            ],
            [
                'nama' => 'IT Service Management',
                'deskripsi' => 'Pendekatan untuk merancang, mengirimkan, mengelola, dan meningkatkan layanan TI.'
            ],
            [
                'nama' => 'Dynamic Programming',
                'deskripsi' => 'Metode pemecahan masalah kompleks dengan memecahnya menjadi sub-masalah yang lebih sederhana.'
            ],
            [
                'nama' => 'Social Computing',
                'deskripsi' => 'Studi tentang perilaku sosial manusia dalam konteks komputasi dan interaksi manusia-komputer.'
            ],
            [
                'nama' => 'Hybrid Mobile App Development',
                'deskripsi' => 'Pengembangan aplikasi mobile yang dapat berjalan di berbagai platform menggunakan teknologi web.'
            ],
            [
                'nama' => 'Agile Project Management',
                'deskripsi' => 'Metodologi pengelolaan proyek yang berfokus pada pengiriman iteratif dan adaptif.'
            ],
            [
                'nama' => 'Manajemen Proses Bisnis',
                'deskripsi' => 'Pendekatan sistematis untuk meningkatkan proses bisnis organisasi.'
            ],
            [
                'nama' => 'Customer Relationship Management',
                'deskripsi' => 'Strategi dan teknologi untuk mengelola interaksi perusahaan dengan pelanggan.'
            ],
            [
                'nama' => 'Adoption of Technology',
                'deskripsi' => 'Studi tentang penerimaan dan penggunaan teknologi baru oleh individu dan organisasi.'
            ],
            [
                'nama' => 'Web Development',
                'deskripsi' => 'Pengembangan aplikasi dan situs web untuk internet atau intranet.'
            ],
            [
                'nama' => 'Geographic Information System',
                'deskripsi' => 'Sistem untuk menangkap, menyimpan, menganalisis, dan mempresentasikan data geografis.'
            ],
            [
                'nama' => 'UI Design',
                'deskripsi' => 'Desain antarmuka pengguna yang fokus pada estetika dan tampilan visual.'
            ],
            [
                'nama' => 'UX Design',
                'deskripsi' => 'Desain pengalaman pengguna yang berfokus pada interaksi dan kepuasan pengguna.'
            ],
            [
                'nama' => 'Creative Digital Solution',
                'deskripsi' => 'Pengembangan solusi digital inovatif untuk memecahkan masalah bisnis.'
            ],
            [
                'nama' => 'Digital Interaction',
                'deskripsi' => 'Studi tentang interaksi manusia dengan teknologi digital.'
            ],
            [
                'nama' => 'System Thinking',
                'deskripsi' => 'Pendekatan holistik untuk memahami sistem yang saling berhubungan.'
            ],
            [
                'nama' => 'Teori Graph',
                'deskripsi' => 'Studi tentang grafik sebagai model hubungan antara objek.'
            ],
            [
                'nama' => 'Clustering',
                'deskripsi' => 'Teknik pengelompokan data berdasarkan kesamaan karakteristik.'
            ],
            [
                'nama' => 'Risk Management',
                'deskripsi' => 'Proses identifikasi, penilaian, dan pengendalian risiko dalam organisasi.'
            ],
            [
                'nama' => 'Strategic Planning',
                'deskripsi' => 'Proses perencanaan jangka panjang untuk mencapai tujuan organisasi.'
            ],
            [
                'nama' => 'Supply Chain',
                'deskripsi' => 'Manajemen aliran barang, informasi, dan dana dari pemasok ke konsumen.'
            ],
            [
                'nama' => 'Tata Kelola dan Manajemen TI',
                'deskripsi' => 'Kerangka kerja untuk memastikan TI mendukung dan memungkinkan pencapaian strategi organisasi.'
            ],
            [
                'nama' => 'Security Network',
                'deskripsi' => 'Keamanan jaringan komputer dari akses tidak sah, penyalahgunaan, atau serangan.'
            ],
            [
                'nama' => 'E-Health',
                'deskripsi' => 'Penggunaan teknologi informasi dan komunikasi dalam layanan kesehatan.'
            ],
            [
                'nama' => 'IoT',
                'deskripsi' => 'Internet of Things - jaringan perangkat fisik yang terhubung dan bertukar data.'
            ]
        ];

        foreach ($bidangPenelitian as $bidang) {
            DB::table('bidang_penelitian')->insert([
                'nama' => $bidang['nama'],
                'deskripsi' => $bidang['deskripsi'],
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeder bidang penelitian berhasil dijalankan!');
        $this->command->info('Total data: ' . count($bidangPenelitian));
    }
    }

