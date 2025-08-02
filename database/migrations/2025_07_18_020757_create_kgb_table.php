<?php

// database/migrations/xxxx_xx_xx_create_kgb_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKgbTable extends Migration
{
    public function up()
    {
        Schema::create('kgb', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('tmt_kgb_lama')->nullable();
            $table->date('tmt_kgb_baru')->nullable();
            $table->string('masa_kerja_golongan'); // Format: "4 tahun"
            $table->string('golongan');
            $table->bigInteger('gaji_lama');
            $table->bigInteger('gaji_baru');
            $table->string('sk_kgb')->nullable(); // Path file SK PDF
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kgb');
    }
}
