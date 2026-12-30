<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * نموذج الملف الشخصي وإعدادات الموقع (Profile)
 * يضم الهوية العامة، النبذة الشخصية، الأهداف، إعدادات اللغة والمظهر،
 * إعدادات الـ SEO، وضع الصيانة، وترتيب/إظهار أقسام الموقع العام.
 */
class Profile extends Model
{
    /**
     * الترتيب الافتراضي لأقسام الموقع العام مع حالة الإظهار.
     */
    public const DEFAULT_SECTIONS = [
        ['key' => 'hero', 'visible' => true],
        ['key' => 'about', 'visible' => true],
        ['key' => 'projects', 'visible' => true],
        ['key' => 'skills', 'visible' => true],
        ['key' => 'education', 'visible' => true],
        ['key' => 'experience', 'visible' => true],
        ['key' => 'certificates', 'visible' => true],
        ['key' => 'contact', 'visible' => true],
    ];

    protected $fillable = [
        'user_id',
        'site_name_ar',
        'site_name_en',
        'site_description_ar',
        'site_description_en',
        'full_name_ar',
        'full_name_en',
        'title_ar',
        'title_en',
        'short_bio_ar',
        'short_bio_en',
        'about_ar',
        'about_en',
        'goals_ar',
        'goals_en',
        'location_ar',
        'location_en',
        'availability_ar',
        'availability_en',
        'email',
        'phone',
        'avatar_path',
        'logo_path',
        'favicon_path',
        'og_image_path',
        'seo_title_ar',
        'seo_title_en',
        'seo_description_ar',
        'seo_description_en',
        'years_experience',
        'default_locale',
        'default_theme',
        'timezone',
        'date_format',
        'auto_detect_locale',
        'maintenance_mode',
        'maintenance_message_ar',
        'maintenance_message_en',
        'notify_on_message',
        'notify_email',
        'section_settings',
    ];

    protected function casts(): array
    {
        return [
            'years_experience' => 'integer',
            'auto_detect_locale' => 'boolean',
            'maintenance_mode' => 'boolean',
            'notify_on_message' => 'boolean',
            'section_settings' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * إرجاع الحقل المترجم حسب اللغة الحالية مع استخدام اللغة الأخرى كبديل آمن.
     */
    public function localized(string $field): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';
        $fallback = $locale === 'en' ? 'ar' : 'en';

        return (string) ($this->{$field . '_' . $locale} ?: $this->{$field . '_' . $fallback} ?: '');
    }

    /**
     * إنشاء رابط واتساب ديناميكي بناءً على رقم الهاتف المُعد في لوحة التحكم
     * بدلاً من تثبيت الرقم داخل القوالب.
     */
    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (! $digits) {
            return null;
        }

        if (strlen($digits) === 9 && str_starts_with($digits, '7')) {
            $digits = '967' . $digits;
        }

        return 'https://wa.me/' . $digits;
    }

    /**
     * إرجاع قائمة أقسام الموقع العام بترتيبها وحالة ظهورها،
     * مع ضمان عدم ضياع أي قسم افتراضي في حال كانت الإعدادات ناقصة.
     *
     * @return list<array{key: string, visible: bool}>
     */
    public function orderedSections(): array
    {
        $saved = is_array($this->section_settings) ? $this->section_settings : [];
        $allowedKeys = array_column(self::DEFAULT_SECTIONS, 'key');
        $seen = [];
        $result = [];

        foreach ($saved as $item) {
            if (! is_array($item) || ! isset($item['key']) || ! in_array($item['key'], $allowedKeys, true)) {
                continue;
            }
            if (in_array($item['key'], $seen, true)) {
                continue;
            }
            $seen[] = $item['key'];
            $result[] = [
                'key' => $item['key'],
                'visible' => (bool) ($item['visible'] ?? true),
            ];
        }

        foreach (self::DEFAULT_SECTIONS as $default) {
            if (! in_array($default['key'], $seen, true)) {
                $result[] = $default;
            }
        }

        return $result;
    }

    public function isSectionVisible(string $key): bool
    {
        foreach ($this->orderedSections() as $section) {
            if ($section['key'] === $key) {
                return $section['visible'];
            }
        }

        return true;
    }

    /**
     * تنسيق أي تاريخ وفق صيغة التاريخ والمنطقة الزمنية المُختارة من الإعدادات.
     */
    public function formatDate(?\DateTimeInterface $date): string
    {
        if (! $date) {
            return '—';
        }

        $format = in_array($this->date_format, ['Y-m-d', 'd/m/Y', 'M d, Y', 'd-m-Y'], true)
            ? $this->date_format
            : 'Y-m-d';

        return $date->format($format);
    }
}
