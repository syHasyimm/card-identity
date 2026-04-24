<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kartus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('desain_card_id')->constrained('desain_cards')->cascadeOnDelete();
            $table->enum('status', ['draft', 'generated', 'printed'])->default('draft');
            $table->string('file_path')->nullable()->comment('Path file kartu yang sudah di-generate');
            $table->timestamp('generated_at')->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamps();

            $table->unique(['siswa_id', 'desain_card_id'], 'kartu_siswa_desain_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartus');
    }
};
