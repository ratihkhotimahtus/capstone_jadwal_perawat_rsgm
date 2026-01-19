<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('requests', function (Blueprint $table) {
            // Tambahkan kolom approved_by_kepala_perawat
            $table->string('approved_by_kepala_perawat', 20)
                ->default('pending')
                ->after('request_status');
        });
    }

    public function down()
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn('approved_by_kepala_perawat');
        });
    }
};