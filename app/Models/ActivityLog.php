<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج سجل النشاط (ActivityLog)
 * يوثّق الإجراءات المهمة في لوحة التحكم مع نوع العملية والوقت.
 * تنبيه أمني: لا تُخزَّن أبداً كلمات المرور أو المفاتيح السرية في هذا السجل.
 */
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'entity_type',
        'description_ar',
        'description_en',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function localizedDescription(): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{'description_' . $locale} ?: $this->{'description_' . $fallback} ?: '');
    }

    public static function record(string $action, string $entityType, string $descAr, string $descEn, ?int $userId = null): void
    {
        static::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'description_ar' => $descAr,
            'description_en' => $descEn,
        ]);
    }
}
