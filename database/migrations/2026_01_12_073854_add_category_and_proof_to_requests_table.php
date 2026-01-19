<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('requests', function (Blueprint $table) {
            // Menambah kolom kategori (Sakit/Lainnya) setelah kolom schedule_id
            $table->string('category')->default('alasan_lain')->after('schedule_id'); 
            
            // Menambah kolom untuk menyimpan nama file foto surat sakit setelah alasan
            $table->string('proof_file')->nullable()->after('request_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['category', 'proof_file']);
        });
    }
};
