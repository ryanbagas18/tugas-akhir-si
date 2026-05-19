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
        Schema::create('targets', function (Blueprint $table) {
            $table->id('id_target');
            
        
            $table->unsignedBigInteger('id_sesi');
            $table->foreign('id_sesi')->references('id_sesi')->on('latihans')->onDelete('cascade');
            
            $table->foreignId('id_materi')->constrained('materis', 'id_materi')->onDelete('cascade');
            
            $table->enum('kategori_target', ['intonasi', 'diksi', 'ritmik', 'dinamika', 'makna_lagu']);
            $table->integer('birama_start_target');
            $table->integer('birama_end_target');
            $table->text('deskripsi_target')->nullable();
            $table->integer('urutan')->default(1);
            
            $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamp('created_at')->useCurrent();
            
            $table->unique(['id_sesi', 'id_materi', 'kategori_target']);
        });
    }   

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('targets');
    }
};
