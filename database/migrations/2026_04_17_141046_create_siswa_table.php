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
       Schema::create('siswa', function (Blueprint $table) {
        $table->id();
        $table->string('nisn', 20)->unique()->nullable();
        $table->string('nama', 100);
        $table->enum('jenjang', ['TK', 'SD', 'SMP']); // Penentu sekolahnya
        $table->string('kelas', 10); // Misal: 1, 2, 7, atau A (untuk TK)
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->text('alamat')->nullable();
        $table->string('no_hp_orang_tua', 15)->nullable();
        $table->timestamps();
     });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
