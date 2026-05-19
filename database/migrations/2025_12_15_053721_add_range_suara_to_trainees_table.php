<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('trainees', function (Blueprint $table) {
        // Menambahkan kolom range_suara (varchar) setelah kolom jenis_suara
        // Gunakan nullable jaga-jaga data lama belum punya range
        $table->string('range_suara')->nullable()->after('jenis_suara'); 
    });
}

        public function down()
        {
            Schema::table('trainees', function (Blueprint $table) {
                $table->dropColumn('range_suara');
            });
        }
};
