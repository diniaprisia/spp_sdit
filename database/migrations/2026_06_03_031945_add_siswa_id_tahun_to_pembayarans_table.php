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
        Schema::table('pembayarans', function (Blueprint $table) {
          $table->foreignId('siswa_id')->nullable()->constrained('siswa')->nullOnDelete()->after('id');
          $table->string('tahun')->nullable()->after('bulan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
         $table->dropForeign(['siswa_id']);
         $table->dropColumn(['siswa_id','tahun']);
        });
    }
};
