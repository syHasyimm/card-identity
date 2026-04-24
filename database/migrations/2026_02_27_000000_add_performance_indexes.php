<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kartus', function (Blueprint $table) {
            $table->index('status');
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->index('kelas');
            $table->index('nama');
        });
    }

    public function down(): void
    {
        Schema::table('kartus', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('siswas', function (Blueprint $table) {
            $table->dropIndex(['kelas']);
            $table->dropIndex(['nama']);
        });
    }
};
