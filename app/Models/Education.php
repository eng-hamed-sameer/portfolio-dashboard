<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج المؤهلات الدراسية (Education) مع دعم حالة النشر is_published.
 */
class Education extends Model
{
    protected $table = 'education';

    protected $fillable = [
        'user_id',
        'degree_ar',
        'degree_en',
        'institution_ar',
        'institution_en',
        'field_ar',
        'field_en',
        'description_ar',
        'description_en',
        'start_year',
        'end_year',
        'is_current',
        'is_published',
        'grade',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'start_year' => 'integer',
            'end_year' => 'integer',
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
