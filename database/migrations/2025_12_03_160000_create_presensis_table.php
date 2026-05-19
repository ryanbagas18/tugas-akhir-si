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
        Schema::create('presensis', function (Blueprint $table) {
                $table->id('id_kehadiran');
                $table->foreignId('id_trainee')->constrained('trainees', 'id_trainee')->onDelete('cascade');
                
                $table->unsignedBigInteger('id_sesi');
                $table->foreign('id_sesi')->references('id_sesi')->on('latihans')->onDelete('cascade');
                
                $table->enum('status_kehadiran', ['hadir', 'izin', 'sakit', 'alpha'])->nullable();
                $table->text('alasan_ketidakhadiran')->nullable();
                
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
                
                $table->unique(['id_trainee', 'id_sesi']);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
