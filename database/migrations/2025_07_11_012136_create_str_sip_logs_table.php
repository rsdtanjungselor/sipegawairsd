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
        Schema::create('str_sip_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('str_sip_id'); // relasi ke STR/SIP
            $table->unsignedBigInteger('edited_by'); // user yang mengedit
            $table->text('data_lama'); // data lama disimpan dalam format JSON
            $table->timestamps();
        
            $table->foreign('str_sip_id')->references('id')->on('str_sip')->onDelete('cascade');
            $table->foreign('edited_by')->references('id')->on('users')->onDelete('cascade');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('str_sip_logs');
    }
};
