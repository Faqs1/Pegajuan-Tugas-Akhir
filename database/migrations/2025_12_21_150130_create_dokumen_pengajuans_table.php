<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_sidang_id')->constrained('pengajuan_sidangs')->onDelete('cascade');
            
            // 8 jenis dokumen (7 wajib + 1 opsional)
            $table->enum('jenis_dokumen', [
                'draft_proposal',           // 1. Draft Proposal TA (WAJIB)
                'khs_100_sks',              // 2. KHS ≥100 SKS (WAJIB)
                'khs_metodologi',           // 3. KHS Metodologi (WAJIB)
                'bimbingan_pembimbing1',    // 4. Logbook Bimbingan 1 (WAJIB)
                'bimbingan_pembimbing2',    // 5. Logbook Bimbingan 2 (WAJIB jika ada pembimbing 2)
                'sertifikat_ept',           // 6. Sertifikat EPRT (WAJIB)
                'sidang_tingkat1',          // 7. Hasil Sidang Tingkat 1 (WAJIB)
                'dokumen_tambahan'          // 8. Dokumen tambahan (OPSIONAL)
            ]);
            
            // Informasi file asli
            $table->string('nama_asli');          // Nama file asli dari user
            $table->string('nama_file')->unique(); // Nama file setelah direname (unik)
            
            // DUA FIELD INI YANG PENTING:
            $table->string('path_file');          // Path di storage: 'dokumen/proposal/proposal_123.pdf'
            $table->string('url')->nullable();    // URL lengkap: 'http://domain/storage/dokumen/proposal/proposal_123.pdf'
            
            // Metadata file
            $table->string('mime_type')->nullable(); // 'application/pdf', 'image/jpeg', dll
            $table->integer('size')->nullable();     // Size in bytes
            $table->string('extension')->nullable(); // 'pdf', 'jpg', 'docx', dll
            
            // Status verifikasi
            $table->boolean('terverifikasi')->default(false);
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('verified_at')->nullable();
            
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // ============ INDEKS PENTING ============
            
            // Satu pengajuan hanya boleh punya satu file per jenis dokumen
            $table->unique(['pengajuan_sidang_id', 'jenis_dokumen']);
            
            // Index untuk performa query
            $table->index(['pengajuan_sidang_id', 'jenis_dokumen']);
            $table->index('jenis_dokumen');
            $table->index('terverifikasi');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengajuans');
    }
};