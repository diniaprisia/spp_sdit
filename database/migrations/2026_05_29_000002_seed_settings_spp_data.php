<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Isi settings biaya SPP per jenjang (bisa diedit di menu Pengaturan)
        $settings = [
            ['key' => 'spp_tkit',    'value' => '250000',  'keterangan' => 'Biaya SPP TKIT per bulan'],
            ['key' => 'spp_sdit',    'value' => '350000',  'keterangan' => 'Biaya SPP SDIT per bulan'],
            ['key' => 'spp_smpit',   'value' => '450000',  'keterangan' => 'Biaya SPP SMPIT per bulan'],
            ['key' => 'bank_bni',    'value' => '1234567890',  'keterangan' => 'No. Rekening BNI'],
            ['key' => 'bank_bri',    'value' => '9876543210',  'keterangan' => 'No. Rekening BRI'],
            ['key' => 'bank_mandiri','value' => '1122334455',  'keterangan' => 'No. Rekening Mandiri'],
            ['key' => 'nama_sekolah','value' => 'Perguruan Islam Juara Kota Padang Panjang', 'keterangan' => 'Nama Sekolah'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'keterangan' => $setting['keterangan'], 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'spp_tkit', 'spp_sdit', 'spp_smpit',
            'bank_bni', 'bank_bri', 'bank_mandiri', 'nama_sekolah'
        ])->delete();
    }
};
