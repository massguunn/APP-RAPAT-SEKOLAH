<?php

namespace App\Models;

use App\Models\User;
use App\Models\PesertaRapat;
use Illuminate\Database\Eloquent\Model;

class Rapat extends Model
{
    protected $table = 'rapat';

    protected $fillable = [
        'judul',
        'agenda',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'status',
        'created_by'
    ];

    // User yang membuat rapat
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Daftar peserta rapat
    public function peserta()
    {
        return $this->hasMany(PesertaRapat::class, 'rapat_id');
    }

    public function presensi()
{
    return $this->hasMany(PresensiRapat::class);
}

public function notulen()
{
    return $this->hasOne(Notulen::class, 'rapat_id');
}
}