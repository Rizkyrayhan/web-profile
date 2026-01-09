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
        Schema::create('lat10_keahlians_23312171', function (Blueprint $table) {
            $table->id();
            $table->string('nama_keahlian', 100);
            $table->text('deskripsi')->nullable();
            $table->string('icon', 100)->default('fas fa-code');
            $table->integer('level')->default(1); // 1=beginner, 2=intermediate, 3=advanced
            $table->boolean('visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lat10_keahlians_23312171');
    }
};
