<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_induk', 10);
            $table->foreign('nomor_induk')->references('nomor_induk')->on('users');
            $table->foreignId('jenis_surat_id')->constrained('jenis_surat');
            $table->string('kode_prodi', 10);
            $table->foreign('kode_prodi')->references('kode_prodi')->on('program_studi');
            $table->enum('status_pengajuan', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu');
            $table->datetime('tanggal_pengajuan')->useCurrent();
            $table->datetime('tanggal_persetujuan')->nullable();
            $table->string('catatan_kaprodi', 255)->nullable();
            $table->string('catatan_tu', 255)->nullable();
            $table->string('file_surat', 255)->nullable();
            $table->datetime('tanggal_upload')->nullable();
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diupload_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
    }
};
