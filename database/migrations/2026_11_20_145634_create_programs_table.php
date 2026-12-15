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
    Schema::create('programs', function (Blueprint $table) {
        $table->id();
        $table->string('category'); // '1_tahun', '2_tahun', 'spa_executive'
        $table->string('badge_label')->nullable(); // Contoh: 'Program 1 Tahun', 'SPA Program'
        $table->string('title'); // Contoh: 'Dining Room & Cabin Steward'
        $table->text('description');
        $table->unsignedBigInteger('price'); // Simpan angka murni, misal: 17000000
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        $table->integer('sort_order')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
