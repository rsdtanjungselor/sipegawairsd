<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutiMengetahuisTable extends Migration
{
    public function up()
    {
        Schema::create('cuti_mengetahuis', function (Blueprint $table) {
            $table->id();

            // Foreign key ke pengajuan cuti
            $table->unsignedBigInteger('pengajuan_cuti_id');
            $table->foreign('pengajuan_cuti_id')
                ->references('id')->on('pengajuan_cutis')
                ->onDelete('cascade');

            // Foreign key ke users
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            // Tambahan informasi
            $table->string('jabatan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamp('disetujui_pada')->nullable();

            $table->timestamps();

            // Optional: kombinasi unik agar tidak ada duplikat
            $table->unique(['pengajuan_cuti_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cuti_mengetahuis');
    }
}
