<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan_sidangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('jenis_sidang',['proposal','hasil'])->default('proposal');
            $table->string('nim')->nullable();
            $table->string('judul_ta', 255);
            $table->text('latar_belakang');
            $table->text('metode_penelitian');
            $table->json('bidang_penelitian')->nullable();
            $table->string('lab', 100);
            $table->string('dosen_pem1', 100);
            $table->string('dosen_pem2', 100)->nullable();
            $table->date('tanggal_ujian')->nullable();
            $table->time('waktu')->nullable();
            $table->string('ruangan', 50)->nullable();
            $table->foreignId('dosen_penguji_1')->nullable()->constrained('dosens')->onDelete('set null');
            $table->foreignId('dosen_penguji_2')->nullable()->constrained('dosens')->onDelete('set null');

// APPROVAL DOSEN PENGUJI
            $table->enum('approval_dosen_1', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('approval_dosen_2', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason_dosen_1')->nullable();
              $table->text('rejection_reason_dosen_2')->nullable();
            $table->enum('status', ['diajukan', 'diterima', 'ditolak','menunggu_persetujuan'])->default('diajukan');
         $table->timestamps();
         

            
               

            // Tambahkan kolom untuk alasan penolakan dari masing-masing dosen
            
          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_sidangs');
    }
};
