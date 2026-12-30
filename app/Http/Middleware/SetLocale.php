<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * وسيط تحديد اللغة والمنطقة الزمنية (SetLocale)
 * يفصل بين تفضيل لغة الزائر في الموقع العام وتفضيل لغة المدير في لوحة التحكم:
 * - في مسارات الإدارة (/admin*): تُستخدم لغة الإدارة المحفوظة (admin_locale / hs_admin_locale) إن وُجدت.
 * - في الموقع العام:
 *   1) إذا اختار الزائر لغة يدوياً (كوكي hs_portfolio_locale أو session locale_manual)، تُحترم دائماً ولا تُستبدل.
 *   2) في أول زيارة فقط (إذا كان الكشف التلقائي مفعّلاً): تُكتشف لغة المتصفح من Accept-Language:
 *      ar* => العربية RTL | en* => الإنجليزية LTR | غير ذلك => العربية RTL افتراضياً، وتُحفظ كتفضيل مبدئي.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = null;
        if (Schema::hasTable('profiles')) {
            try {
                $profile = Profile::query()->first();
            } catch (Throwable) {
                $profile = null;
            }
        }

        // ضبط المنطقة الزمنية إذا كانت صالحة
        $tz = $profile?->timezone;
        if ($tz && in_array($tz, \DateTimeZone::listIdentifiers(), true)) {
            config(['app.timezone' => $tz]);
            date_default_timezone_set($tz);
        }

        // 1) مسارات الإدارة: احترام تفضيل لغة المدير المستقل إن وُجد
        if (($request->is('admin') || $request->is('admin/*')) && Auth::check()) {
            $adminLocale = $request->session()->get('admin_locale')
                ?: $request->cookie('hs_admin_locale');

            if (in_array($adminLocale, ['ar', 'en'], true)) {
                $request->session()->put('admin_locale', $adminLocale);
                App::setLocale($adminLocale);

                return $next($request);
            }
        }

        // 2) تفضيل الزائر اليدوي المحفوظ (لا يُستبدل أبداً بالكشف التلقائي)
        $cookieLocale = $request->cookie('hs_portfolio_locale');
        if (in_array($cookieLocale, ['ar', 'en'], true)) {
            $request->session()->put('locale', $cookieLocale);
            $request->session()->put('locale_manual', true);
            App::setLocale($cookieLocale);

            return $next($request);
        }

        $sessionLocale = $request->session()->get('locale');
        if (in_array($sessionLocale, ['ar', 'en'], true) && $request->session()->get('locale_manual', false)) {
            App::setLocale($sessionLocale);

            return $next($request);
        }

        // 3) في أول زيارة: استخدام التفضيل المبدئي المحفوظ في الجلسة أو الكشف من المتصفح
        if (in_array($sessionLocale, ['ar', 'en'], true)) {
            App::setLocale($sessionLocale);

            return $next($request);
        }

        $locale = null;
        $autoDetect = $profile ? (bool) $profile->auto_detect_locale : true;

        if ($autoDetect) {
            $acceptLang = (string) $request->header('Accept-Language', '');
            if ($acceptLang !== '') {
                $locale = $this->parsePreferredLanguage($acceptLang);
            }
        }

        if (! in_array($locale, ['ar', 'en'], true)) {
            $defaultLocale = $profile?->default_locale;
            $locale = in_array($defaultLocale, ['ar', 'en'], true) ? $defaultLocale : 'ar';
        }

        $request->session()->put('locale', $locale);
        App::setLocale($locale);

        return $next($request);
    }

    private function parsePreferredLanguage(string $header): ?string
    {
        $parts = explode(',', $header);
        $languages = [];

        foreach ($parts as $part) {
            $segments = explode(';', trim($part));
            $tag = strtolower(trim($segments[0] ?? ''));
            if ($tag === '') {
                continue;
            }
            $q = 1.0;
            foreach (array_slice($segments, 1) as $param) {
                if (str_starts_with(trim($param), 'q=')) {
                    $q = (float) substr(trim($param), 2);
                }
            }
            $languages[] = ['tag' => $tag, 'q' => $q];
        }

        usort($languages, fn ($a, $b) => $b['q'] <=> $a['q']);

        foreach ($languages as $item) {
            if (str_starts_with($item['tag'], 'ar')) {
                return 'ar';
            }
            if (str_starts_with($item['tag'], 'en')) {
                return 'en';
            }
        }

        return 'ar';
    }
}
