<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج الخبرات العملية والتدريبية (Experience) مع دعم حالة النشر is_published.
 */
class Experience extends Model
{
    protected $fillable = [
        'user_id',
        'role_ar',
        'role_en',
        'company_ar',
        'company_en',
        'type',
        'location_ar',
        'location_en',
        'description_ar',
        'description_en',
        'start_date',
        'end_date',
        'is_current',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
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
