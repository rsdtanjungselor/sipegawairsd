<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFileSipToPengajuanSipTable extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_sip', function (Blueprint $table) {
            $table->string('file_sip')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_sip', function (Blueprint $table) {
            $table->dropColumn('file_sip');
        });
    }
}
