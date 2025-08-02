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
    Schema::table('str_sip', function (Blueprint $table) {
        $table->date('tanggal_berlaku')->nullable()->change();
    });
}

public function down()
{
    Schema::table('str_sip', function (Blueprint $table) {
        $table->date('tanggal_berlaku')->nullable(false)->change();
    });
}

};
