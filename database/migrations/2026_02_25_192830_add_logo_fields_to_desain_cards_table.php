<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('desain_cards', function (Blueprint $table) {
            $table->string('logo_nisn')->nullable()->after('logo_sekolah')->comment('Path logo NISN');
            $table->string('logo_dapodik')->nullable()->after('logo_nisn')->comment('Path logo DAPODIK');
        });
    }

    public function down(): void
    {
        Schema::table('desain_cards', function (Blueprint $table) {
            $table->dropColumn(['logo_nisn', 'logo_dapodik']);
        });
    }
};
