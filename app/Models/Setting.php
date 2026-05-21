<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'description'];

    /**
     * Ambil nilai setting berdasarkan key.
     * Contoh: Setting::getValue('bank_bni', 'default')
     */
    public static function getValue(string $key, $default = null): ?string
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set nilai setting (upsert).
     */
    public static function setValue(string $key, string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Ambil biaya SPP berdasarkan grade (kelas).
     */
    public static function getSppFee(int $grade): int
    {
        return (int) static::getValue("spp_grade_{$grade}", 0);
    }
}
