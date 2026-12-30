<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * متحكم الإعدادات المنظّم إلى صفحة رئيسية + 9 صفحات مستقلة (SettingsController):
 * 1) general       — الإعدادات العامة وهوية الموقع
 * 2) account       — الحساب والمعلومات الشخصية
 * 3) locale        — اللغة والمنطقة الزمنية (مع فصل لغة الإدارة عن لغة الزوار)
 * 4) appearance    — المظهر والألوان
 * 5) social        — وسائل التواصل الاجتماعي
 * 6) notifications — الإشعارات والبريد الإلكتروني SMTP
 * 7) security      — الأمان وكلمة المرور
 * 8) seo           — إعدادات SEO والميتا
 * 9) maintenance   — حالة الموقع ووضع الصيانة وترتيب الأقسام
 */
class SettingsController extends Controller
{
    public const SECTIONS = [
        'general' => ['icon' => 'globe', 'num' => 1],
        'account' => ['icon' => 'user', 'num' => 2],
        'locale' => ['icon' => 'clock', 'num' => 3],
        'appearance' => ['icon' => 'sun', 'num' => 4],
        'social' => ['icon' => 'link', 'num' => 5],
        'notifications' => ['icon' => 'bell', 'num' => 6],
        'security' => ['icon' => 'lock', 'num' => 7],
        'seo' => ['icon' => 'search', 'num' => 8],
        'maintenance' => ['icon' => 'wrench', 'num' => 9],
    ];

    /**
     * صفحة الإعدادات الرئيسية (Landing Page) تعرض الأقسام التسعة كبطاقات قابلة للتنقل.
     */
    public function index(Request $request): View
    {
        $profile = Profile::query()->firstOrFail();
        $unreadMessagesCount = ContactMessage::query()->unread()->count();
        $socialCount = SocialLink::query()->where('is_active', true)->count();
        $sectionsMeta = self::SECTIONS;

        return view('settings.index', compact('profile', 'unreadMessagesCount', 'socialCount', 'sectionsMeta'));
    }

    /**
     * عرض صفحة مستقلة لكل قسم من أقسام الإعدادات التسعة بعنوان URL خاص به.
     */
    public function section(Request $request, string $section): View
    {
        if (! array_key_exists($section, self::SECTIONS)) {
            abort(404);
        }

        $profile = Profile::query()->firstOrFail();
        $user = $request->user();
        $socialLinks = SocialLink::query()->orderBy('sort_order')->get();
        $unreadMessagesCount = ContactMessage::query()->unread()->count();

        $smtp = [
            'host' => SiteSetting::getValue('smtp_host', ''),
            'port' => SiteSetting::getValue('smtp_port', '587'),
            'username' => SiteSetting::getValue('smtp_username', ''),
            'encryption' => SiteSetting::getValue('smtp_encryption', 'tls'),
            'from_address' => SiteSetting::getValue('mail_from_address', ''),
            'from_name' => SiteSetting::getValue('mail_from_name', ''),
            'has_password' => SiteSetting::hasValue('smtp_password'),
        ];

        $timezones = [
            'Asia/Aden',
            'Asia/Riyadh',
            'Asia/Dubai',
            'Asia/Kuwait',
            'Asia/Qatar',
            'Africa/Cairo',
            'Asia/Amman',
            'Europe/London',
            'UTC',
        ];

        $sections = $profile->orderedSections();
        $sectionsMeta = self::SECTIONS;
        $adminLocale = $request->session()->get('admin_locale') ?: $request->cookie('hs_admin_locale') ?: app()->getLocale();

        return view('settings.section', compact(
            'profile',
            'user',
            'socialLinks',
            'unreadMessagesCount',
            'section',
            'sectionsMeta',
            'smtp',
            'timezones',
            'sections',
            'adminLocale'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'site_name_ar' => ['required', 'string', 'max:100'],
            'site_name_en' => ['required', 'string', 'max:100'],
            'site_description_ar' => ['nullable', 'string', 'max:500'],
            'site_description_en' => ['nullable', 'string', 'max:500'],
            'full_name_ar' => ['required', 'string', 'max:120'],
            'full_name_en' => ['required', 'string', 'max:120'],
            'title_ar' => ['nullable', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'short_bio_ar' => ['nullable', 'string', 'max:1000'],
            'short_bio_en' => ['nullable', 'string', 'max:1000'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'default_locale' => ['required', 'in:ar,en'],
            'default_theme' => ['required', 'in:dark,light,system'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,webp', 'max:512'],
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar_path'] = UploadHelper::replaceImage($request->file('avatar'), 'avatars', $profile->avatar_path);
        }
        if ($request->hasFile('logo')) {
            $validated['logo_path'] = UploadHelper::replaceImage($request->file('logo'), 'branding', $profile->logo_path);
        }
        if ($request->hasFile('favicon')) {
            $validated['favicon_path'] = UploadHelper::replaceImage($request->file('favicon'), 'branding', $profile->favicon_path, ['ico', 'png', 'webp']);
        }

        unset($validated['avatar'], $validated['logo'], $validated['favicon']);
        $validated['years_experience'] = $validated['years_experience'] ?? 0;

        $profile->update($validated);
        ActivityLog::record('updated', 'settings', 'تم تحديث إعدادات الموقع والمعلومات الشخصية.', 'Updated site settings and profile details.');

        return redirect()->route('settings.section', 'general')->with('success', __('ui.updated_success'));
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'site_name_ar' => ['required', 'string', 'max:100'],
            'site_name_en' => ['required', 'string', 'max:100'],
            'site_description_ar' => ['nullable', 'string', 'max:500'],
            'site_description_en' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,webp', 'max:512'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = UploadHelper::replaceImage($request->file('logo'), 'branding', $profile->logo_path);
        } elseif ($request->boolean('remove_logo') && $profile->logo_path) {
            UploadHelper::deleteIfExists($profile->logo_path);
            $validated['logo_path'] = null;
        }

        if ($request->hasFile('favicon')) {
            $validated['favicon_path'] = UploadHelper::replaceImage($request->file('favicon'), 'branding', $profile->favicon_path, ['ico', 'png', 'webp']);
        } elseif ($request->boolean('remove_favicon') && $profile->favicon_path) {
            UploadHelper::deleteIfExists($profile->favicon_path);
            $validated['favicon_path'] = null;
        }

        unset($validated['logo'], $validated['favicon'], $validated['remove_logo'], $validated['remove_favicon']);
        $profile->update($validated);

        ActivityLog::record('updated', 'settings', 'تم تحديث الهوية العامة للموقع.', 'Updated general site identity settings.');

        return redirect()->route('settings.section', 'general')->with('success', __('ui.updated_success'));
    }

    public function updateAccount(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();
        $user = $request->user();

        $validated = $request->validate([
            'account_name' => ['required', 'string', 'max:120'],
            'account_email' => ['required', 'email', 'max:160', 'unique:users,email,' . $user->id],
            'full_name_ar' => ['required', 'string', 'max:120'],
            'full_name_en' => ['required', 'string', 'max:120'],
            'title_ar' => ['nullable', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'short_bio_ar' => ['nullable', 'string', 'max:1000'],
            'short_bio_en' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update([
            'name' => $validated['account_name'],
            'email' => $validated['account_email'],
        ]);

        $profileData = collect($validated)->except(['account_name', 'account_email', 'avatar'])->all();
        $profileData['years_experience'] = $profileData['years_experience'] ?? 0;

        if ($request->hasFile('avatar')) {
            $profileData['avatar_path'] = UploadHelper::replaceImage($request->file('avatar'), 'avatars', $profile->avatar_path);
        }

        $profile->update($profileData);

        ActivityLog::record('updated', 'settings', 'تم تحديث بيانات الحساب والمعلومات الشخصية.', 'Updated account and personal info.');

        return redirect()->route('settings.section', 'account')->with('success', __('ui.updated_success'));
    }

    public function updateLocale(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'default_locale' => ['required', 'in:ar,en'],
            'auto_detect_locale' => ['nullable', 'boolean'],
            'timezone' => ['required', 'string', 'max:64', 'timezone'],
            'date_format' => ['required', 'in:Y-m-d,d/m/Y,M d, Y,d-m-Y'],
        ]);

        $validated['auto_detect_locale'] = $request->boolean('auto_detect_locale');
        $profile->update($validated);

        ActivityLog::record('updated', 'settings', 'تم تحديث إعدادات اللغة والمنطقة الزمنية.', 'Updated language and timezone settings.');

        return redirect()->route('settings.section', 'locale')->with('success', __('ui.updated_success'));
    }

    public function updateAppearance(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'default_theme' => ['required', 'in:light,dark,system'],
        ]);

        $profile->update($validated);

        ActivityLog::record('updated', 'settings', 'تم تحديث المظهر الافتراضي للموقع.', 'Updated default website theme.');

        return redirect()->route('settings.section', 'appearance')->with('success', __('ui.updated_success'));
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'notify_on_message' => ['nullable', 'boolean'],
            'notify_email' => ['nullable', 'email', 'max:160'],
            'smtp_host' => ['nullable', 'string', 'max:160'],
            'smtp_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'smtp_username' => ['nullable', 'string', 'max:160'],
            'smtp_password' => ['nullable', 'string', 'max:255'],
            'smtp_encryption' => ['nullable', 'in:tls,ssl,none'],
            'mail_from_address' => ['nullable', 'email', 'max:160'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
        ]);

        $profile->update([
            'notify_on_message' => $request->boolean('notify_on_message'),
            'notify_email' => $validated['notify_email'] ?? null,
        ]);

        SiteSetting::setValue('smtp_host', $validated['smtp_host'] ?? '');
        SiteSetting::setValue('smtp_port', (string) ($validated['smtp_port'] ?? '587'));
        SiteSetting::setValue('smtp_username', $validated['smtp_username'] ?? '');
        SiteSetting::setValue('smtp_encryption', $validated['smtp_encryption'] ?? 'tls');
        SiteSetting::setValue('mail_from_address', $validated['mail_from_address'] ?? '');
        SiteSetting::setValue('mail_from_name', $validated['mail_from_name'] ?? '');

        if (! empty($validated['smtp_password'])) {
            SiteSetting::setValue('smtp_password', $validated['smtp_password'], true);
        }

        ActivityLog::record('updated', 'settings', 'تم تحديث إعدادات الإشعارات والبريد الإلكتروني.', 'Updated notifications and email settings.');

        return redirect()->route('settings.section', 'notifications')->with('success', __('ui.updated_success'));
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'seo_title_ar' => ['nullable', 'string', 'max:160'],
            'seo_title_en' => ['nullable', 'string', 'max:160'],
            'seo_description_ar' => ['nullable', 'string', 'max:320'],
            'seo_description_en' => ['nullable', 'string', 'max:320'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,webp', 'max:512'],
        ]);

        if ($request->hasFile('og_image')) {
            $validated['og_image_path'] = UploadHelper::replaceImage($request->file('og_image'), 'seo', $profile->og_image_path);
        }
        if ($request->hasFile('favicon')) {
            $validated['favicon_path'] = UploadHelper::replaceImage($request->file('favicon'), 'branding', $profile->favicon_path, ['ico', 'png', 'webp']);
        }

        unset($validated['og_image'], $validated['favicon']);
        $profile->update($validated);

        ActivityLog::record('updated', 'settings', 'تم تحديث إعدادات SEO والوسوم الوصفية.', 'Updated SEO and metadata settings.');

        return redirect()->route('settings.section', 'seo')->with('success', __('ui.updated_success'));
    }

    public function updateMaintenance(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'maintenance_mode' => ['nullable', 'boolean'],
            'maintenance_message_ar' => ['nullable', 'string', 'max:1000'],
            'maintenance_message_en' => ['nullable', 'string', 'max:1000'],
            'sections' => ['nullable', 'array'],
            'sections.*.key' => ['required', 'in:hero,about,projects,skills,education,experience,certificates,contact'],
            'sections.*.order' => ['nullable', 'integer', 'min:1', 'max:50'],
            'sections.*.visible' => ['nullable', 'boolean'],
        ]);

        $data = [
            'maintenance_mode' => $request->boolean('maintenance_mode'),
            'maintenance_message_ar' => $validated['maintenance_message_ar'] ?? null,
            'maintenance_message_en' => $validated['maintenance_message_en'] ?? null,
        ];

        if (! empty($validated['sections']) && is_array($validated['sections'])) {
            $normalized = [];
            foreach ($validated['sections'] as $idx => $item) {
                $normalized[] = [
                    'key' => $item['key'],
                    'order' => (int) ($item['order'] ?? ($idx + 1)),
                    'visible' => ! empty($item['visible']),
                ];
            }
            usort($normalized, fn ($a, $b) => $a['order'] <=> $b['order']);
            $data['section_settings'] = array_map(fn ($item) => [
                'key' => $item['key'],
                'visible' => $item['visible'],
            ], $normalized);
        }

        $profile->update($data);

        ActivityLog::record('updated', 'settings', 'تم تحديث حالة الموقع ووضع الصيانة وترتيب الأقسام.', 'Updated maintenance mode and section ordering.');

        return redirect()->route('settings.section', 'maintenance')->with('success', __('ui.updated_success'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('settings.section', 'security')
                ->withErrors(['current_password' => __('ui.current_password_wrong')]);
        }

        $user->update(['password' => $validated['password']]);
        ActivityLog::record('updated', 'settings', 'تم تحديث كلمة مرور الإدارة.', 'Updated admin password.');

        return redirect()->route('settings.section', 'security')->with('success', __('ui.password_updated_success'));
    }
}
