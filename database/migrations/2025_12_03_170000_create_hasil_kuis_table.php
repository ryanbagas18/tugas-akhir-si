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
        Schema::create('hasil_kuis', function (Blueprint $table) {
            $table->id('id_hasil');
            $table->foreignId('id_trainee')->constrained('trainees', 'id_trainee')->onDelete('cascade');
            $table->foreignId('id_kuis')->constrained('kuis', 'id_kuis')->onDelete('cascade');
            
            $table->string('jawaban_pengguna', 255);
            $table->boolean('apakah_benar');
            $table->decimal('skor', 5, 2)->nullable();
            $table->integer('waktu_pengerjaan')->nullable();
            $table->enum('tingkat_kesulitan', ['mudah', 'sedang', 'sulit']);
            
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['id_trainee', 'id_kuis']);
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_kuis');
    }
};
