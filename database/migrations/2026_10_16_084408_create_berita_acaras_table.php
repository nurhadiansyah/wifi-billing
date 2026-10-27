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
        Schema::create('berita_acaras', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_dokumen')->nullable();
            $table->json('tipe_pekerjaan')->nullable(); // installation, maintenance, technical_visit
            $table->string('hari')->nullable();
            $table->string('tanggal')->nullable();
            $table->string('bulan')->nullable();
            $table->string('tahun')->nullable();
            $table->string('pelanggan_instansi')->nullable();
            $table->string('pelanggan_diwakili')->nullable();
            $table->string('pelanggan_nama')->nullable();
            $table->string('pelanggan_jabatan')->nullable();
            $table->text('pelanggan_alamat')->nullable();
            $table->string('iforte_nama')->nullable();
            $table->string('iforte_jabatan')->nullable();
            $table->text('keterangan')->nullable();
            $table->longText('ttd_pelanggan')->nullable();
            $table->longText('ttd_iforte')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_acaras');
    }
};
