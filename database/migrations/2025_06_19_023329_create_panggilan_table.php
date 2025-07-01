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
        Schema::create('panggilan', function (Blueprint $table) {
            $table->id();
            $table->string('no_laporan');
            $table->string('nomor_telepon');
            $table->integer('jumlah_panggilan');
            $table->string('nama_pelapor');
            $table->dateTime('waktu_laporan');
            $table->string('diterima');
            $table->string('kategori');
            $table->string('status');
            $table->string('petugas');
            $table->string('dokumentasi');
            $table->text('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('panggilan');
    }
};
