<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notulen', function (Blueprint $table) {

            $table->id();

            $table->foreignId('rapat_id')
                ->unique()
                ->constrained('rapat')
                ->cascadeOnDelete();

            $table->string('judul');

            $table->longText('isi');

            $table->longText('keputusan')->nullable();

            $table->string('lampiran')->nullable();

            $table->foreignId('dibuat_oleh')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notulen');
    }
};