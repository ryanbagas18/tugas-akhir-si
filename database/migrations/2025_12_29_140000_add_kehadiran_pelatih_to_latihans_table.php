<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('latihans', 'kehadiran_pelatih')) {
            Schema::table('latihans', function (Blueprint $table) {
                $table->boolean('kehadiran_pelatih')->default(true)->after('jenis_sesi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('latihans', 'kehadiran_pelatih')) {
            Schema::table('latihans', function (Blueprint $table) {
                $table->dropColumn('kehadiran_pelatih');
            });
        }
    }
};
