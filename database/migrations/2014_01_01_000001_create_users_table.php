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
        Schema::create('users', function (Blueprint $table) {
            
            $table->id('id_user');
            
            

            $table->unsignedBigInteger('id_anggota')->nullable()->unique();
            $table->foreign('id_anggota')->references('id_anggota')->on('anggotas')->onDelete('cascade');

            // Kolom Login
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif');

            $table->unsignedBigInteger('id_role')->index();
            $table->foreign('id_role')->references('id_role')->on('user_roles')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};