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
        Schema::create('materis', function (Blueprint $table) {
                $table->id('id_materi');
                $table->string('judul_lagu', 100);
                $table->integer('total_bars');
                $table->integer('total_halaman')->nullable();
                $table->string('file_notasi', 255)->nullable();
                
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
             });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
