<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desain_cards', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->comment('Nama template desain');
            $table->text('deskripsi')->nullable();
            $table->string('orientasi')->default('landscape')->comment('landscape atau portrait');
            $table->string('background_depan')->nullable()->comment('Path gambar background depan');
            $table->string('background_belakang')->nullable()->comment('Path gambar background belakang');
            $table->string('warna_primary')->default('#1e40af')->comment('Warna utama hex');
            $table->string('warna_secondary')->default('#f97316')->comment('Warna sekunder hex');
            $table->string('warna_teks')->default('#1e293b')->comment('Warna teks hex');
            $table->string('nama_sekolah')->nullable()->comment('Nama sekolah pada kartu');
            $table->string('logo_sekolah')->nullable()->comment('Path logo sekolah');
            $table->string('alamat_sekolah')->nullable();
            $table->json('konfigurasi')->nullable()->comment('Konfigurasi layout JSON tambahan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desain_cards');
    }
};
