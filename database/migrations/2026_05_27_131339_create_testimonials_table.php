<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ganti 'Table $table' menjadi 'Blueprint $table'
        Schema::create('testimonials', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('name');         // Nama Alumni
            $table->string('role');         // Jabatan / Tempat Kerja (ex: Assistant Cook - Carnival)
            $table->text('content');        // Isi Kesaksian / Testimoni
            $table->string('avatar')->nullable(); // Foto Alumni
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
