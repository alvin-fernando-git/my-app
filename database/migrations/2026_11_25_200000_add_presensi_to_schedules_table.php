<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->enum('presensi_status', ['belum_dibuka', 'dibuka', 'ditutup'])->default('belum_dibuka');
            $table->timestamp('presensi_dibuka_pada')->nullable();
            $table->timestamp('presensi_ditutup_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['presensi_status', 'presensi_dibuka_pada', 'presensi_ditutup_pada']);
        });
    }
};
