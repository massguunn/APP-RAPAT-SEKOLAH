<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_rapat', function (Blueprint $table) {

            $table->id();

            $table->foreignId('rapat_id')
                  ->constrained('rapat')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->enum('status_undangan',[
                'diundang',
                'hadir',
                'izin',
                'tidak_hadir'
            ])->default('diundang');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_rapat');
    }
};