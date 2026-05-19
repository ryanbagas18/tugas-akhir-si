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
        Schema::table('latihans', function (Blueprint $table) {
            // Drop foreign key constraint
            $table->dropForeign(['id_klasifikasi']);
            
            // Drop the column
            $table->dropColumn('id_klasifikasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('latihans', function (Blueprint $table) {
            // Add the column back
            $table->foreignId('id_klasifikasi')->constrained('klasifikasis', 'id_klasifikasi')->onDelete('cascade');
        });
    }
};
