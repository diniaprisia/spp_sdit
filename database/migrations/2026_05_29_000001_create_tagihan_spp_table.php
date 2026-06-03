<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->string('bulan');       // contoh: Januari
            $table->integer('tahun');      // contoh: 2026
            $table->decimal('jumlah', 12, 2);
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas'])->default('belum_bayar');
            $table->foreignId('pembayaran_id')->nullable()->constrained('pembayarans')->nullOnDelete();
            $table->timestamps();
            $table->unique(['siswa_id', 'bulan', 'tahun']); // cegah duplikat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_spp');
    }
};
