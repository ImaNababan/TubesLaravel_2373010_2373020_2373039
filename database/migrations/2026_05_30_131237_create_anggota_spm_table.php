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
        Schema::create('anggota_spm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spm_id')->constrained('surat_pengantar_matkul')->cascadeOnDelete();
            $table->string('nomor_induk', 10);
            $table->foreign('nomor_induk')->references('nomor_induk')->on('users');
            $table->unique(['spm_id', 'nomor_induk']);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggota_spm');
    }
};
