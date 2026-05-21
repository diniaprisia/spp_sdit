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
      Schema::table('ekskuls', function (Blueprint $table) {
        $table->string('jadwal')->nullable()->after('biaya');
        $table->string('pelatih')->nullable()->after('jadwal');
        });
    }

    public function down(): void
    {
      Schema::table('ekskuls', function (Blueprint $table) {
        $table->dropColumn(['jadwal', 'pelatih']);
       });
    }
};
