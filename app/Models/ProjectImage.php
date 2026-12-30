<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج صور معرض المشروع (ProjectImage)
 * يرتبط بكل مشروع عبر علاقة BelongsTo لعرض أكثر من صورة لكل مشروع.
 */
class ProjectImage extends Model
{
    protected $fillable = [
        'project_id',
        'image_path',
        'caption_ar',
        'caption_en',
        'sort_order',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function localizedCaption(): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{'caption_' . $locale} ?: $this->{'caption_' . $fallback} ?: '');
    }
}
