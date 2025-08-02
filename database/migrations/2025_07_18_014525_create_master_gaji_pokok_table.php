<?php

// database/migrations/xxxx_xx_xx_create_master_gaji_pokok_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterGajiPokokTable extends Migration
{
    public function up()
    {
        Schema::create('master_gaji_pokok', function (Blueprint $table) {
            $table->id();
            $table->string('golongan');
            $table->integer('masa_kerja_tahun'); // misalnya 0-32 tahun
            $table->bigInteger('gaji');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_gaji_pokok');
    }
}

