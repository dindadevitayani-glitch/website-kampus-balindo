<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // Nama & gelar instruktur
            $table->string('subject');           // Mata kuliah yang diajar
            $table->text('description');         // Deskripsi pengalaman
            $table->string('photo')->nullable(); // Foto profil
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};