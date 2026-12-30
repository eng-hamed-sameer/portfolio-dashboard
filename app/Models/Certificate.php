<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج الشهادات والدورات (Certificate) مع دعم الوصف وحالة النشر.
 */
class Certificate extends Model
{
    protected $fillable = [
        'user_id',
        'title_ar',
        'title_en',
        'issuer_ar',
        'issuer_en',
        'description_ar',
        'description_en',
        'issued_at',
        'credential_id',
        'credential_url',
        'image_path',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{$field . '_' . $locale} ?: $this->{$field . '_' . $fallback} ?: '');
    }
}
