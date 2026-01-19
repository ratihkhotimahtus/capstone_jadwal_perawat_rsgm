<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('schedule_change_requests', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada
            if (!Schema::hasColumn('schedule_change_requests', 'approved_by_kepala_perawat')) {
                $table->string('approved_by_kepala_perawat', 20)->default('menunggu')->after('request_status');
            }
            
            if (!Schema::hasColumn('schedule_change_requests', 'approved_by_direktur')) {
                $table->string('approved_by_direktur', 20)->default('menunggu')->after('approved_by_kepala_perawat');
            }
        });
    }

    public function down()
    {
        Schema::table('schedule_change_requests', function (Blueprint $table) {
            if (Schema::hasColumn('schedule_change_requests', 'approved_by_kepala_perawat')) {
                $table->dropColumn('approved_by_kepala_perawat');
            }
            
            if (Schema::hasColumn('schedule_change_requests', 'approved_by_direktur')) {
                $table->dropColumn('approved_by_direktur');
            }
        });
    }
};