<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notulen extends Model
{
    protected $table = 'notulen';

protected $fillable = [
    'rapat_id',
    'hasil_rapat',
    'keputusan',
    'tindak_lanjut',
    'dibuat_oleh',
];
}
