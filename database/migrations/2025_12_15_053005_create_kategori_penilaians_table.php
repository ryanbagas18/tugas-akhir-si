<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up()
    {
        Schema::create('kategori_penilaians', function (Blueprint $table) {
            $table->id('id_kategori_penilaian');
            $table->string('nama_kategori'); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kategori_penilaians');
    }
};