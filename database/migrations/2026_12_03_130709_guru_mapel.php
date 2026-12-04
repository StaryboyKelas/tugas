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
        Schema::create('guru_mapel', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel gurus
            $table->foreignId('guru_id')
                ->constrained('gurus')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Relasi ke tabel mapels
            $table->foreignId('mapel_id')
                ->constrained('mapels')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->timestamps();

            // Mencegah pasangan guru dan mapel yang sama dicatat dua kali
            $table->unique(['guru_id', 'mapel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
