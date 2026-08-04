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
      Schema::create('slip_gaji', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->unsignedBigInteger('id_pegawai');
        $table->tinyInteger('bulan');
        $table->smallInteger('tahun');
        $table->bigInteger('gaji_pokok');
        $table->bigInteger('total_pendapatan');
        $table->bigInteger('total_potongan');
        $table->bigInteger('gaji_bersih');
        $table->timestamps();
        $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gaji');
    }
};
