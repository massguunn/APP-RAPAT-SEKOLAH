<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([

            'nama' => 'Administrator',

            'username' => 'admin',

            'email' => 'admin@sman1keruak.sch.id',

            'no_hp' => '08123456789',

            'password' => Hash::make('admin123'),

            'role' => 'admin',

            'status' => 'aktif',

        ]);
    }
}