<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presensi_rapat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('rapat_id')
                  ->constrained('rapat')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->time('jam_datang')->nullable();

            $table->time('jam_pulang')->nullable();

            $table->enum('status',[
                'hadir',
                'izin',
                'tidak_hadir'
            ])->default('hadir');

            $table->text('keterangan')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presensi_rapat');
    }
};