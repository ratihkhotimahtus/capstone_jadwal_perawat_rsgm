<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedules';

    protected $fillable = [
        'user_id',
        'schedule_date',
        'shift_id',
    ];

    protected $casts = [
        'schedule_date' => 'date',
    ];

    /**
     * Relasi ke User (Perawat)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Shift
     */
    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    /**
     * Relasi ke Request
     */
    public function requests()
    {
        return $this->hasMany(RequestModel::class, 'schedule_id');
    }

     

}