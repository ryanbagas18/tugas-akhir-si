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
        Schema::create('latihans', function (Blueprint $table) {
                $table->id('id_sesi');
                $table->string('nama_sesi', 100);
                $table->date('tanggal_sesi');
                $table->time('waktu_mulai');
                $table->time('waktu_selesai');
                $table->string('lokasi', 100);
                $table->enum('jenis_sesi', ['reguler', 'tambahan', 'teori', 'camp', 'konser']);
                
                $table->foreignId('id_klasifikasi')->constrained('klasifikasis', 'id_klasifikasi')->onDelete('cascade');
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('latihans');
    }
};
