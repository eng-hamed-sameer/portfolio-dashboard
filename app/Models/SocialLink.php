<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج روابط التواصل الاجتماعي (SocialLink)
 * يضمن عدم عرض أي رابط معطّل أو فارغ أو غير آمن على الموقع العام.
 */
class SocialLink extends Model
{
    protected $fillable = [
        'user_id',
        'platform',
        'label_ar',
        'label_en',
        'url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * نطاق الاستعلام للروابط النشطة والصالحة فقط للظهور للزوار.
     */
    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereNotNull('url')
            ->where('url', '!=', '');
    }

    public function isSafePublicUrl(): bool
    {
        $url = trim((string) $this->url);
        if ($url === '') {
            return false;
        }

        return (bool) preg_match('#^(https?://|mailto:|tel:)#i', $url);
    }

    public function localizedLabel(): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{'label_' . $locale} ?: $this->{'label_' . $fallback} ?: '');
    }
}
