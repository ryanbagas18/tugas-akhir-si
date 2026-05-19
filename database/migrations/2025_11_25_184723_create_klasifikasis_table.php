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
        Schema::create('klasifikasis', function (Blueprint $table) {
                $table->id('id_klasifikasi');
                $table->string('nama_klasifikasi', 50)->unique();
                $table->string('kode_klasifikasi', 20)->unique();
                $table->text('deskripsi')->nullable();
                $table->integer('urutan_level')->unique();
                $table->decimal('target_nilai_minimal', 5, 2);
                
                $table->foreignId('id_user')->constrained('users', 'id_user')->onDelete('cascade');
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klasifikasis');
    }
};
