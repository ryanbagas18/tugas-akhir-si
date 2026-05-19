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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id('id_anggota'); 
            $table->string('nrp', 20)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->unique();
            $table->enum('jenis_suara', ['Sopran', 'Alto', 'Tenor', 'Bass']);
            $table->string('nomor_telepon', 20);
            $table->enum('fakultas', ['Teknik', 'Psikologi', 'Teknobiologi', 'Bisnis dan Ekonomika', 'Hukum','Farmasi','Industri Kreatif','Kedokteran']);
            $table->text('pengalaman_musik');
            $table->date('tanggal_bergabung');
            $table->enum('status_keanggotaan', ['anggota_aktif', 'alumni', 'pengurus']);
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
