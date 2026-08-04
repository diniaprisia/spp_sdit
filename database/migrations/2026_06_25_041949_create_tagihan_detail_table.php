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
        Schema::create('tagihan_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tagihan_spp_id');
            $table->string('nama_item');
            $table->bigInteger('jumlah');
            $table->timestamps();

            $table->foreign('tagihan_spp_id')->references('id')->on('tagihan_spp')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_detail');
    }
};
