<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\ContactMessage;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

/**
 * مزوّد الخدمة الرئيسي للتطبيق (AppServiceProvider)
 * يشارك البيانات الأساسية مع جميع القوالب (الملف الشخصي، اللغة، الاتجاه،
 * عدد الرسائل والإشعارات غير المقروءة للمدير فقط حفاظاً على الخصوصية).
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $locale = app()->getLocale() === 'en' ? 'en' : 'ar';

            $profile = null;
            $unreadMessages = 0;
            $unreadNotifications = 0;
            $recentNotifications = collect();

            try {
                if (Schema::hasTable('profiles')) {
                    $profile = Profile::query()->first();
                }

                // عدّادات الرسائل والإشعارات تُحسب فقط للمدير المسجّل دخوله
                if (Auth::check()) {
                    if (Schema::hasTable('contact_messages')) {
                        $unreadMessages = ContactMessage::query()
                            ->where('is_read', false)
                            ->when(Schema::hasColumn('contact_messages', 'is_archived'), fn ($q) => $q->where('is_archived', false))
                            ->count();
                    }

                    if (Schema::hasTable('admin_notifications')) {
                        $unreadNotifications = AdminNotification::query()->where('is_read', false)->count();
                        $recentNotifications = AdminNotification::query()->latest()->take(5)->get();
                    }
                }
            } catch (Throwable) {
                // تجنب فشل عرض صفحات الخطأ في حال عدم جاهزية قاعدة البيانات
            }

            $view->with([
                'siteProfile' => $profile,
                'currentLocale' => $locale,
                'isRtl' => $locale === 'ar',
                'unreadMessagesCount' => $unreadMessages,
                'unreadNotificationsCount' => $unreadNotifications,
                'recentAdminNotifications' => $recentNotifications,
            ]);
        });
    }
}
