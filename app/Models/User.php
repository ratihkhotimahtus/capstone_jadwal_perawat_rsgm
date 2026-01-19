<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

protected $fillable = [
    'nama_lengkap',
    'username',
    'password',
    'posisi',
    'nip',
    'nik', // ✅ BARU
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'gol_darah', // ✅ BARU
    'agama', // ✅ BARU
    'alamat',
    'kabupaten', // ✅ BARU
    'no_telepon',
    'email',
    'pendidikan',
    'jenis_perawat',
    'tanggal_masuk',
    'status_aktif',
    'dokumen_files',
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relasi ke Schedule
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'user_id');
    }

    /**
     * Relasi ke Request
     */
    public function requests()
    {
        return $this->hasMany(RequestModel::class, 'user_id');
    }

    /**
     * Check apakah user adalah kepala perawat
     */
    public function isKepalaPerawat()
    {
        return $this->posisi === 'kepala perawat';
    }

    /**
     * Check apakah user adalah perawat
     */
    public function isPerawat()
    {
        return $this->posisi === 'perawat';
    }
}