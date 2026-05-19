<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
            public function up()
        {
            // Migration ini tidak diperlukan karena kolom id_kategori_penilaian 
            // sudah ditambahkan di migration 2025_11_25_184730_create_aspeks_table.php
            // Kosongkan untuk menghindari error duplicate column
        }

        public function down()
        {
            // Tidak ada yang perlu di-rollback
        }
};