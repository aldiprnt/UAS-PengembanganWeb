<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_antrian_klinik', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pasien', 100);
            $table->string('kontak', 20);
            $table->string('layanan', 20);                 // konsultasi | store
            $table->text('keluhan')->nullable();
            $table->unsignedInteger('urutan');             // nomor urut per hari per layanan
            $table->date('tanggal');
            $table->string('status', 20)->default('menunggu'); // menunggu | dipanggil | selesai
            $table->timestamps();

            $table->unique(['tanggal', 'layanan', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_antrian_klinik');
    }
};