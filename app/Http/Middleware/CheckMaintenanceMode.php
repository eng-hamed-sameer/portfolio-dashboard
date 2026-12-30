<?php

namespace App\Http\Middleware;

use App\Models\Profile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * وسيط وضع الصيانة (CheckMaintenanceMode)
 * عند تفعيل وضع الصيانة من الإعدادات:
 * - يرى الزوار صفحة صيانة منسّقة باللغتين (503).
 * - يبقى المدير المسجّل دخوله قادراً على تصفح الموقع ولوحة التحكم بأمان.
 * - تبقى مسارات تسجيل الدخول والخروج وتبديل اللغة وفحص الصحة متاحة دائماً.
 */
class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return $next($request);
        }

        if (
            $request->is('login', 'logout', 'locale/*', 'theme/*', 'up', 'css/*', 'js/*', 'uploads/*', 'favicon.ico', 'robots.txt')
        ) {
            return $next($request);
        }

        $profile = null;
        if (Schema::hasTable('profiles')) {
            try {
                $profile = Profile::query()->first();
            } catch (Throwable) {
                $profile = null;
            }
        }

        if ($profile && $profile->maintenance_mode) {
            return response()->view('errors.maintenance', [
                'profile' => $profile,
            ], 503);
        }

        return $next($request);
    }
}
