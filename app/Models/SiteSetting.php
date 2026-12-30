<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * نموذج إعدادات النظام العامة والمشفّرة (SiteSetting)
 * يُستخدم لتخزين إعدادات البريد الإلكتروني SMTP والقيم الحساسة بشكل مشفّر
 * بدلاً من تعديل ملف .env من المتصفح أو كشف كلمات المرور.
 */
class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'is_encrypted',
    ];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $record = static::query()->where('key', $key)->first();
        if (! $record || $record->value === null || $record->value === '') {
            return $default;
        }

        if ($record->is_encrypted) {
            try {
                return Crypt::decryptString($record->value);
            } catch (Throwable) {
                return $default;
            }
        }

        return $record->value;
    }

    public static function setValue(string $key, ?string $value, bool $encrypt = false): void
    {
        $stored = $value;
        if ($encrypt && $value !== null && $value !== '') {
            $stored = Crypt::encryptString($value);
        }

        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $stored,
                'is_encrypted' => $encrypt,
            ]
        );
    }

    /**
     * يتحقق هل يوجد بريد SMTP محفوظ دون كشف قيمته.
     */
    public static function hasValue(string $key): bool
    {
        if (! Schema::hasTable('site_settings')) {
            return false;
        }

        $val = static::query()->where('key', $key)->value('value');

        return $val !== null && $val !== '';
    }
}
