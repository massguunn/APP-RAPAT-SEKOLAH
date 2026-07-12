<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiRapat extends Model
{
    protected $table = 'presensi_rapat';

    protected $fillable = [
        'rapat_id',
        'user_id',
        'jam_datang',
        'jam_pulang',
        'status',
        'keterangan'
    ];

    public function rapat()
    {
        return $this->belongsTo(Rapat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}