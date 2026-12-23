<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_kandidat')->unique()->constrained('kandidat', 'id_kandidat')->onDelete('cascade');
            $table->decimal('skor_akhir', 6, 4);
            $table->integer('ranking');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};