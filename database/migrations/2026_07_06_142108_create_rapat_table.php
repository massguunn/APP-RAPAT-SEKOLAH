<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapat', function (Blueprint $table) {

            $table->id();

            $table->string('judul');

            $table->text('agenda');

            $table->date('tanggal');

            $table->time('jam_mulai');

            $table->time('jam_selesai')->nullable();

            $table->string('tempat');

            $table->enum('status',[
                'draft',
                'terjadwal',
                'selesai',
                'dibatalkan'
            ])->default('draft');

            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapat');
    }
};