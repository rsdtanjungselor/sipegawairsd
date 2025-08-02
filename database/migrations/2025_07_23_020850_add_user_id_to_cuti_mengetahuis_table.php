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
        Schema::table('cuti_mengetahuis', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('pengajuan_cuti_id')->constrained()->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('cuti_mengetahuis', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
    
};
