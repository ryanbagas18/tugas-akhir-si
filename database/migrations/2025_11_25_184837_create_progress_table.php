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
        Schema::create('progress', function (Blueprint $table) {
            $table->id('id_progress');
            
            $table->foreignId('id_target')->constrained('targets', 'id_target')->onDelete('cascade');
            
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
        
            $table->unsignedBigInteger('id_materi')->nullable();
            $table->foreign('id_materi')->references('id_materi')->on('materis')->onDelete('set null');
            
            
            $table->integer('birama_start_realisasi');
            $table->integer('birama_end_realisasi');
            $table->enum('tingkat_penguasaan', ['belum', 'sedang', 'menguasai', 'mahir']);
            $table->decimal('progress_persentase', 5, 2)->nullable();
            $table->text('catatan_pelatih')->nullable();
            
            $table->timestamps();
            

            $table->unique(['id_target', 'id_user']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress');
    }
};