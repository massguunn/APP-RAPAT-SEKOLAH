<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliMurid extends Model
{
    protected $table = 'users';
    protected $fillable = [
    'nama',
    'username',
    'email',
    'no_hp',
];
}
