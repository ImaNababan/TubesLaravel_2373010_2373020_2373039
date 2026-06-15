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
        Schema::create('surat_pengantar_matkul', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuan')->cascadeOnDelete();
            $table->string('kode_mk', 20);
            $table->foreign('kode_mk')->references('kode_mk')->on('mata_kuliah');
            $table->string('tujuan_perusahaan', 255);
            $table->string('alamat_perusahaan', 255);
            $table->string('nama_pic_perusahaan', 100)->nullable();
            $table->string('jabatan_pic', 100)->nullable();
            $table->string('divisi_perusahaan', 100)->nullable();
            $table->string('keperluan', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_pengantar_matkul');
    }
};
