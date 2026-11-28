<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            // Lamaran dihapus -> jadwalnya ikut terhapus (BR-J5)
            $table->foreignId('application_id')->constrained()->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('note')->nullable();
            $table->timestamps();

            // Satu lamaran tidak boleh punya dua jadwal di waktu yang sama (BR-J3)
            $table->unique(['application_id', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};