<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notulen extends Model
{
    protected $table = 'notulen';

    protected $fillable = [

        'rapat_id',
        'judul',
        'isi',
        'keputusan',
        'lampiran',
        'dibuat_oleh'

    ];

    public function rapat()
    {
        return $this->belongsTo(Rapat::class);
    }

    public function pembuat()
    {
        return $this->belongsTo(User::class,'dibuat_oleh');
    }

    public function notulen()
{
    return $this->hasOne(Notulen::class);
}


}