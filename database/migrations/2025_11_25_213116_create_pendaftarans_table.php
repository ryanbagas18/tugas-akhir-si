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
        Schema::create('pendaftarans', function (Blueprint $table) {
                $table->id('id_form');
                $table->string('nrp', 20)->unique();
                $table->string('nama_lengkap', 100);
                $table->string('email', 100)->unique();
    
                $table->string('nomor_telepon', 20)->nullable();
                $table->enum('fakultas', ['Teknik', 'Psikologi', 'Teknobiologi', 'Bisnis dan Ekonomika', 'Hukum','Farmasi','Industri Kreatif','Kedokteran'])->nullable();
                $table->text('pengalaman_musik')->nullable();
                $table->enum('status', ['sukses', 'gagal_duplikasi'])->default('sukses');
                
                $table->unsignedBigInteger('id_user')->nullable();
                $table->foreign('id_user')->references('id_user')->on('users')->onDelete('set null');
                
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
