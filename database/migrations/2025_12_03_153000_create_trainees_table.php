<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trainees', function (Blueprint $table) {
            $table->id('id_trainee'); 
            
    
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            
            $table->foreignId('id_periode')->constrained('periodes', 'id_periode')->onDelete('cascade');
            
            $table->foreignId('id_klasifikasi')->nullable()->constrained('klasifikasis', 'id_klasifikasi')->onDelete('set null');

            $table->enum('jenis_suara', ['Sopran', 'Alto', 'Tenor', 'Bass'])->nullable();
            
            $table->foreignId('id_jadwal')->nullable()->constrained('jadwal_audisis', 'id_jadwal')->onDelete('set null');

            $table->decimal('nilai_akhir', 5, 2)->nullable();
            $table->enum('status', ['aktif', 'lulus', 'gagal', 'mengulang'])->default('aktif');
            $table->decimal('persentase_kehadiran', 5, 2)->default(0.00);
            
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainees');
    }
};