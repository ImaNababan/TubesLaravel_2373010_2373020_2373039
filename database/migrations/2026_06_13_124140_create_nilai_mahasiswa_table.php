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
        Schema::create('nilai_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_induk', 10);
            $table->foreign('nomor_induk')->references('nomor_induk')->on('users');
            $table->string('kode_mk', 20);
            $table->string('nama_mk', 100);
            $table->string('huruf_mutu', 2);
            $table->decimal('mutu', 5, 2)->default(0);
            $table->decimal('angka_mutu', 3, 2);
            $table->tinyInteger('sks');
            $table->tinyInteger('semester');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_mahasiswa');
    }
};
