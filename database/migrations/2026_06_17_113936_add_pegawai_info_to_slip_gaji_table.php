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
        Schema::table('slip_gaji', function (Blueprint $table) {
            $table->string('nama_pegawai')->after('id');
            $table->string('jabatan')->nullable()->after('nama_pegawai');
            $table->string('unit')->nullable()->after('jabatan');
            $table->string('no_rekening')->nullable()->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('slip_gaji', function (Blueprint $table) {
            $table->dropColumn(['nama_pegawai','jabatan','unit','no_rekening']);
        });
    }
};
