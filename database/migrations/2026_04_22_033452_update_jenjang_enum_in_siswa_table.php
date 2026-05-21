<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        \DB::statement("ALTER TABLE siswa MODIFY COLUMN jenjang ENUM('TKIT','SDIT','SMPIT') NOT NULL");
    }

    public function down(): void
    {
        \DB::statement("ALTER TABLE siswa MODIFY COLUMN jenjang ENUM('TK','SD','SMP') NOT NULL");
    }
};
