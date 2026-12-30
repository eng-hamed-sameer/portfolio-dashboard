<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * نموذج المشاريع (Project)
 * يدعم النشر/الإخفاء (is_published)، التصنيف، التمييز (is_featured)،
 * ومعرض الصور عبر علاقة HasMany مع ProjectImage.
 */
class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title_ar',
        'title_en',
        'slug',
        'category',
        'short_desc_ar',
        'short_desc_en',
        'description_ar',
        'description_en',
        'image_path',
        'technologies',
        'project_url',
        'github_url',
        'status',
        'is_featured',
        'is_published',
        'completed_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'completed_at' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * صور معرض المشروع مرتبة حسب sort_order.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * نطاق استعلام لجلب المشاريع المنشورة فقط للموقع العام.
     */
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

    /**
     * تحويل قائمة التقنيات المفصولة بفواصل إلى مصفوفة نظيفة.
     *
     * @return list<string>
     */
    public function techList(): array
    {
        if (! $this->technologies) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->technologies))));
    }
}
