<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {

            $table->id();

            $table->foreignId('wali_murid_id')
                  ->constrained('wali_murid')
                  ->cascadeOnDelete();

            $table->string('nisn',20)->unique();

            $table->string('nama',100);

            $table->string('kelas',20);

            $table->string('jurusan',50)->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};