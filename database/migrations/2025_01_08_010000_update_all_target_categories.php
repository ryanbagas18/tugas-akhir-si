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
        // Update all existing target data from old enum to new enum
        \DB::table('targets')
            ->where('kategori_target', 'lirik')
            ->update(['kategori_target' => 'intonasi']);
            
        \DB::table('targets')
            ->where('kategori_target', 'notasi')
            ->update(['kategori_target' => 'diksi']);
            
        \DB::table('targets')
            ->where('kategori_target', 'ritme')
            ->update(['kategori_target' => 'ritmik']);
            
        \DB::table('targets')
            ->where('kategori_target', 'ekspresi')
            ->update(['kategori_target' => 'dinamika']);
            
        \DB::table('targets')
            ->where('kategori_target', 'harmoni')
            ->update(['kategori_target' => 'makna_lagu']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to old enum values
        \DB::table('targets')
            ->where('kategori_target', 'intonasi')
            ->update(['kategori_target' => 'lirik']);
            
        \DB::table('targets')
            ->where('kategori_target', 'diksi')
            ->update(['kategori_target' => 'notasi']);
            
        \DB::table('targets')
            ->where('kategori_target', 'ritmik')
            ->update(['kategori_target' => 'ritme']);
            
        \DB::table('targets')
            ->where('kategori_target', 'dinamika')
            ->update(['kategori_target' => 'ekspresi']);
            
        \DB::table('targets')
            ->where('kategori_target', 'makna_lagu')
            ->update(['kategori_target' => 'harmoni']);
    }
};
