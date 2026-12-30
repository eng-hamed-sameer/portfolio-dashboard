<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

/**
 * متحكم تبديل اللغة (LocaleController)
 * - يدعم تبديل لغة المدير بشكل مستقل (scope=admin) وحفظها في admin_locale + كوكي hs_admin_locale.
 * - ويدعم تبديل لغة الزائر وحفظها في الجلسة + كوكي hs_portfolio_locale لمنع استبدالها بالكشف التلقائي.
 */
class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (! in_array($locale, ['ar', 'en'], true)) {
            abort(404);
        }

        $scope = $request->query('scope');

        if ($scope === 'admin' && Auth::check()) {
            $request->session()->put('admin_locale', $locale);
            Cookie::queue(cookie('hs_admin_locale', $locale, 60 * 24 * 365, '/', null, $request->isSecure(), false, false, 'Lax'));

            return back();
        }

        $request->session()->put('locale', $locale);
        $request->session()->put('locale_manual', true);
        Cookie::queue(cookie('hs_portfolio_locale', $locale, 60 * 24 * 365, '/', null, $request->isSecure(), false, false, 'Lax'));

        return back();
    }
}
