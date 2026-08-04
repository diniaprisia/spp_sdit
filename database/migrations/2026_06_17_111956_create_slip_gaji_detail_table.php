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
        Schema::create('slip_gaji_detail', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_slip_gaji');
            $table->unsignedBigInteger('id_komponen_gaji')->nullable();
            $table->string('nama_komponen', 100);
            $table->bigInteger('nominal');
            $table->timestamps();

            $table->foreign('id_slip_gaji')->references('id')->on('slip_gaji')->onDelete('cascade');
       });
 }

    public function down(): void
    {
        Schema::dropIfExists('slip_gaji_detail');
    }
};
