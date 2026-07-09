<?php

namespace App\Models;

use App\Models\User;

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

    public function pembuat()
    {
        return $this->belongsTo(User::class,'created_by');
    }

    public function creator()
{
    return $this->belongsTo(User::class,'created_by');
}
}