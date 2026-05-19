<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('periodes', 'jenis_periode')) {
            Schema::table('periodes', function (Blueprint $table) {
                $table->enum('jenis_periode', ['audisi', 'latihan'])->default('audisi')->after('status');
            });
        }

        DB::table('periodes')
            ->whereNull('jenis_periode')
            ->update(['jenis_periode' => 'audisi']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('periodes', 'jenis_periode')) {
            Schema::table('periodes', function (Blueprint $table) {
                $table->dropColumn('jenis_periode');
            });
        }
    }
};
