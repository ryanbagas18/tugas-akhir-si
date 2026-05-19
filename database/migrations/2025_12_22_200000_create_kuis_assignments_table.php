<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuis_assignments', function (Blueprint $table) {
            $table->id('id_assignment');
            $table->foreignId('id_trainee')->constrained('trainees', 'id_trainee')->onDelete('cascade');
            $table->foreignId('id_kuis')->constrained('kuis', 'id_kuis')->onDelete('cascade');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->foreignId('assigned_by')->constrained('users', 'id_user')->onDelete('cascade');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['id_trainee', 'id_kuis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis_assignments');
    }
};
