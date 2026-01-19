<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Tambah role 'kepegawaian' di users
        Schema::table('users', function (Blueprint $table) {
            DB::statement("ALTER TABLE users MODIFY COLUMN posisi ENUM('kepala perawat', 'perawat', 'kepegawaian') NOT NULL");
        });

        // Tambah kolom biodata di users
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip', 50)->nullable()->after('posisi');
            $table->string('tempat_lahir', 100)->nullable()->after('nip');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable()->after('tanggal_lahir');
            $table->text('alamat')->nullable()->after('jenis_kelamin');
            $table->string('no_telepon', 20)->nullable()->after('alamat');
            $table->string('email', 100)->nullable()->after('no_telepon');
            $table->string('pendidikan', 50)->nullable()->after('email');
            $table->enum('jenis_perawat', ['perawat umum', 'perawat gigi'])->nullable()->after('pendidikan');
            $table->date('tanggal_masuk')->nullable()->after('jenis_perawat');
            $table->enum('status_aktif', ['aktif', 'tidak aktif'])->default('aktif')->after('tanggal_masuk');
        });

        // Tambah kolom di requests untuk approval bertingkat
        Schema::table('requests', function (Blueprint $table) {
            $table->enum('approved_by_direktur', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('request_status');
            $table->enum('approved_by_kepala_perawat', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('approved_by_direktur');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            DB::statement("ALTER TABLE users MODIFY COLUMN posisi ENUM('kepala perawat', 'perawat') NOT NULL");
            $table->dropColumn(['nip', 'jenis_perawat', 'tanggal_masuk', 'status_aktif']);
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['approved_by_direktur', 'approved_by_kepala_perawat']);
        });
    }
};