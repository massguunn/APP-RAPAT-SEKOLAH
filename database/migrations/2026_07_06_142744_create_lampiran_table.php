<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran', function (Blueprint $table) {

            $table->id();

            $table->foreignId('rapat_id')
                  ->constrained('rapat')
                  ->cascadeOnDelete();

            $table->string('nama_file');

            $table->string('path_file');

            $table->string('jenis_file')->nullable();

            $table->unsignedBigInteger('ukuran_file')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran');
    }
};