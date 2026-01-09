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
        Schema::create('lat10_proyeks_23312171', function (Blueprint $table) {
            $table->id();
            $table->string('nama_proyek', 150);
            $table->integer('tahun_proyek');
            $table->string('jenis_proyek', 100);
            $table->text('deskripsi')->nullable();
            $table->string('tim')->nullable();
            $table->string('durasi', 50)->nullable();
            $table->string('gambar')->nullable();
            $table->string('video')->nullable();
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lat10_proyeks_23312171');
    }
};
