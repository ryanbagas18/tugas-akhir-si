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
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id('id_penilaian');
            $table->foreignId('id_trainee')->constrained('trainees', 'id_trainee')->onDelete('cascade');
            $table->foreignId('id_jadwal')->constrained('jadwal_audisis', 'id_jadwal')->onDelete('cascade');
            $table->foreignId('id_aspek')->constrained('aspeks', 'id_aspek')->onDelete('cascade');
            
            $table->integer('nilai');
            $table->enum('status_kehadiran', ['hadir', 'tidak_hadir']);
            $table->text('catatan')->nullable();
            
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
