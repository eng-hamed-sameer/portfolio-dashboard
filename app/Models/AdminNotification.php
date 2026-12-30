<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج إشعارات الإدارة (AdminNotification)
 * يخزّن تنبيهات الرسائل الجديدة والنسخ الاحتياطية وأحداث النظام مع حالة القراءة.
 */
class AdminNotification extends Model
{
    protected $fillable = [
        'user_id',
        'contact_message_id',
        'type',
        'title_ar',
        'title_en',
        'body_ar',
        'body_en',
        'link_url',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contactMessage(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class);
    }

    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{$field . '_' . $locale} ?: $this->{$field . '_' . $fallback} ?: '');
    }

    public static function notifyAdmin(
        string $type,
        string $titleAr,
        string $titleEn,
        ?string $bodyAr = null,
        ?string $bodyEn = null,
        ?string $linkUrl = null,
        ?int $contactMessageId = null
    ): self {
        return static::create([
            'user_id' => auth()->id(),
            'contact_message_id' => $contactMessageId,
            'type' => $type,
            'title_ar' => $titleAr,
            'title_en' => $titleEn,
            'body_ar' => $bodyAr,
            'body_en' => $bodyEn,
            'link_url' => $linkUrl,
            'is_read' => false,
        ]);
    }
}
