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
        Schema::table('progress', function (Blueprint $table) {
            // Drop foreign key first to avoid constraint errors
            if (Schema::hasColumn('progress', 'id_materi')) {
                $table->dropForeign(['id_materi']);
                $table->dropColumn('id_materi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('progress', function (Blueprint $table) {
            if (!Schema::hasColumn('progress', 'id_materi')) {
                $table->unsignedBigInteger('id_materi')->nullable();
                $table->foreign('id_materi')
                    ->references('id_materi')
                    ->on('materis')
                    ->onDelete('set null');
            }
        });
    }
};
