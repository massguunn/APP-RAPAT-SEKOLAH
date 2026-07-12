<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesertaRapat extends Model
{
    protected $table = 'peserta_rapat';

    protected $fillable = [
        'rapat_id',
        'user_id',
        'status_undangan',
    ];

    public function rapat()
    {
        return $this->belongsTo(Rapat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function peserta()
{
    return $this->hasMany(PesertaRapat::class);
}
}