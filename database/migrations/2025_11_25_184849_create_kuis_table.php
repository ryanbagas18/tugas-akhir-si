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
        Schema::create('kuis', function (Blueprint $table) {
            $table->id('id_kuis');
            $table->string('judul_kuis', 100);
            $table->foreignId('id_aspek')->constrained('aspeks', 'id_aspek')->onDelete('cascade');
            
            $table->enum('tingkat_kesulitan', ['mudah', 'sedang', 'sulit']);
            $table->enum('jenis_kuis', ['multiple_choice', 'true_false', 'audio_identification']);
            $table->text('konten_kuis');
            $table->json('opsi_jawaban')->nullable();
            $table->string('jawaban_benar', 255);
            $table->text('penjelasan')->nullable();
            $table->integer('waktu_pengerjaan')->nullable();
            
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamps();
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuis');
    }
};
