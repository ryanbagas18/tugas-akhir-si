<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->enum('tipe_lampiran', ['audio', 'image'])->nullable()->after('konten_kuis');
            $table->string('lampiran_path')->nullable()->after('tipe_lampiran');
        });
    }

    public function down(): void
    {
        Schema::table('kuis', function (Blueprint $table) {
            $table->dropColumn(['tipe_lampiran', 'lampiran_path']);
        });
    }
};
