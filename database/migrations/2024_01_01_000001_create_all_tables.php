<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel kelas
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: 1A, 2B, 3C
            $table->integer('grade'); // tingkat: 1-6
            $table->string('homeroom_teacher')->nullable();
            $table->timestamps();
        });

        // Tabel siswa
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique(); // Nomor Induk Siswa
            $table->string('name');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->string('parent_name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // Tabel ekskul
        Schema::create('extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // contoh: Pramuka, Futsal, Tari
            $table->text('description')->nullable();
            $table->decimal('monthly_fee', 10, 2)->default(0); // biaya per bulan
            $table->string('schedule')->nullable(); // contoh: Senin 14:00
            $table->string('trainer')->nullable(); // nama pelatih
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // Tabel pendaftaran ekskul siswa
        Schema::create('student_extracurriculars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('extracurricular_id')->constrained()->onDelete('cascade');
            $table->date('enrolled_at');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
            $table->unique(['student_id', 'extracurricular_id']);
        });

        // Tabel tagihan SPP
        Schema::create('spp_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->integer('month'); // 1-12
            $table->integer('year');
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas'])->default('belum_bayar');
            $table->timestamps();
            $table->unique(['student_id', 'month', 'year']);
        });

        // Tabel tagihan ekskul
        Schema::create('ekskul_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('extracurricular_id')->constrained()->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->decimal('amount', 10, 2);
            $table->date('due_date');
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas'])->default('belum_bayar');
            $table->timestamps();
            $table->unique(['student_id', 'extracurricular_id', 'month', 'year']);
        });

        // Tabel pembayaran (bukti transfer)
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('payment_code')->unique(); // kode unik pembayaran
            $table->enum('payment_type', ['spp', 'ekskul', 'gabungan']);
            $table->decimal('total_amount', 10, 2);
            $table->enum('bank', ['BNI', 'BRI', 'Mandiri']);
            $table->string('account_number'); // rekening tujuan
            $table->string('transfer_proof')->nullable(); // path bukti transfer
            $table->string('sender_name')->nullable(); // nama pengirim di struk
            $table->date('transfer_date')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['menunggu', 'diverifikasi', 'ditolak'])->default('menunggu');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });

        // Pivot: payment ke spp_bills
        Schema::create('payment_spp_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('spp_bill_id')->constrained()->onDelete('cascade');
        });

        // Pivot: payment ke ekskul_bills
        Schema::create('payment_ekskul_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('ekskul_bill_id')->constrained()->onDelete('cascade');
        });

        // Tabel pengaturan (biaya SPP per kelas, rekening bank, dll)
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_ekskul_bills');
        Schema::dropIfExists('payment_spp_bills');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('ekskul_bills');
        Schema::dropIfExists('spp_bills');
        Schema::dropIfExists('student_extracurriculars');
        Schema::dropIfExists('extracurriculars');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('settings');
    }
};
