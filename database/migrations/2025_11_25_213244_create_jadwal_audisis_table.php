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
        Schema::create('jadwal_audisis', function (Blueprint $table) {
                $table->id('id_jadwal');
                $table->foreignId('id_periode')->constrained('periodes', 'id_periode')->onDelete('cascade');
                $table->date('tanggal_audisi');
                $table->time('waktu_mulai');
                $table->time('waktu_selesai');
                $table->integer('slot_maksimal');
                $table->integer('slot_terisi')->default(0);
                $table->string('lokasi', 100);
                
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_audisis');
    }
};
