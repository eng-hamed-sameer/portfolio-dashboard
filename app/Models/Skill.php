<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج المهارات (Skill) مع دعم حالة النشر is_published.
 */
class Skill extends Model
{
    protected $fillable = [
        'user_id',
        'name_ar',
        'name_en',
        'category',
        'proficiency',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'proficiency' => 'integer',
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

    public function localizedName(): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{'name_' . $locale} ?: $this->{'name_' . $fallback} ?: '');
    }
}
