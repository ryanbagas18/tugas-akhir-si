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
        Schema::create('aspeks', function (Blueprint $table) {
                $table->id('id_aspek');
                $table->foreignId('id_kategori_penilaian')->index()->constrained('kategori_penilaians', 'id_kategori_penilaian')->onDelete('cascade');

                $table->string('nama_aspek', 100);
                $table->decimal('bobot', 3, 2);
                $table->integer('nilai_maksimal');
                $table->text('deskripsi')->nullable();
                
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */ 
    public function down(): void
    {
        Schema::dropIfExists('aspeks');
    }
};
