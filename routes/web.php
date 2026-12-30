<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| مسارات الموقع العام متعدد الصفحات (Public Multi-Page Portfolio Routes)
|--------------------------------------------------------------------------
| كل تبويب في الموقع العام يفتح صفحته المستقلة بعنوان URL خاص به،
| مع عرض المحتوى المنشور فقط (is_published = true).
*/
Route::get('/', [PortfolioController::class, 'home'])->name('portfolio.home');
Route::get('/about', [PortfolioController::class, 'about'])->name('portfolio.about');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('portfolio.projects');
Route::get('/projects/{slug}', [PortfolioController::class, 'project'])->name('portfolio.project');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('portfolio.skills');
Route::get('/education', [PortfolioController::class, 'education'])->name('portfolio.education');
Route::get('/experience', [PortfolioController::class, 'experience'])->name('portfolio.experience');
Route::get('/certificates', [PortfolioController::class, 'certificates'])->name('portfolio.certificates');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('portfolio.contact');

// توافق مع الروابط القديمة لمشاريع البورتفوليو
Route::redirect('/portfolio/projects/{slug}', '/projects/{slug}', 301);

// تحسين محركات البحث (SEO): Sitemap & Robots.txt
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');

// إرسال رسالة تواصل من الزوار (محمي بـ CSRF و Rate Limit و Honeypot ومنع التكرار)
Route::post('/contact', [ContactController::class, 'sendMessage'])
    ->middleware('throttle:6,1')
    ->name('contact.send');

// تبديل اللغة وحفظ الاختيار اليدوي (العربية RTL / الإنجليزية LTR)
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

/*
|--------------------------------------------------------------------------
| مسارات المصادقة (Authentication)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| مسارات لوحة التحكم المحمية تحت /admin (Protected Admin Routes)
|--------------------------------------------------------------------------
| جميع مسارات الإدارة معزولة تحت بادئة /admin لمنع أي تعارض مع صفحات الموقع العام.
*/
Route::middleware('auth')->prefix('admin')->group(function (): void {
    // الرئيسية للوحة التحكم
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // من أنا (إدارة جميع الحقول الشخصية والنبذة والأهداف والصورة 4×6)
    Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');
    Route::delete('/about/avatar', [AboutController::class, 'destroyAvatar'])->name('about.avatar.destroy');

    // المشاريع ومعرض الصور وحالة النشر
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::patch('/projects/{project}/toggle-publish', [ProjectController::class, 'togglePublish'])->name('projects.toggle-publish');
    Route::post('/projects/{project}/images', [ProjectController::class, 'storeGalleryImage'])->name('projects.images.store');
    Route::delete('/projects/{project}/images/{image}', [ProjectController::class, 'destroyGalleryImage'])->name('projects.images.destroy');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // المهارات
    Route::get('/skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skills', [SkillController::class, 'store'])->name('skills.store');
    Route::get('/skills/{skill}/edit', [SkillController::class, 'edit'])->name('skills.edit');
    Route::put('/skills/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::patch('/skills/{skill}/toggle-publish', [SkillController::class, 'togglePublish'])->name('skills.toggle-publish');
    Route::delete('/skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

    // التعليم
    Route::get('/education', [EducationController::class, 'index'])->name('education.index');
    Route::post('/education', [EducationController::class, 'store'])->name('education.store');
    Route::get('/education/{education}/edit', [EducationController::class, 'edit'])->name('education.edit');
    Route::put('/education/{education}', [EducationController::class, 'update'])->name('education.update');
    Route::patch('/education/{education}/toggle-publish', [EducationController::class, 'togglePublish'])->name('education.toggle-publish');
    Route::delete('/education/{education}', [EducationController::class, 'destroy'])->name('education.destroy');

    // الخبرات
    Route::get('/experience', [ExperienceController::class, 'index'])->name('experience.index');
    Route::post('/experience', [ExperienceController::class, 'store'])->name('experience.store');
    Route::get('/experience/{experience}/edit', [ExperienceController::class, 'edit'])->name('experience.edit');
    Route::put('/experience/{experience}', [ExperienceController::class, 'update'])->name('experience.update');
    Route::patch('/experience/{experience}/toggle-publish', [ExperienceController::class, 'togglePublish'])->name('experience.toggle-publish');
    Route::delete('/experience/{experience}', [ExperienceController::class, 'destroy'])->name('experience.destroy');

    // الشهادات والدورات
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/{certificate}/edit', [CertificateController::class, 'edit'])->name('certificates.edit');
    Route::put('/certificates/{certificate}', [CertificateController::class, 'update'])->name('certificates.update');
    Route::patch('/certificates/{certificate}/toggle-publish', [CertificateController::class, 'togglePublish'])->name('certificates.toggle-publish');
    Route::delete('/certificates/{certificate}', [CertificateController::class, 'destroy'])->name('certificates.destroy');

    // التواصل ورسائل الزوار وروابط الحسابات
    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::put('/contact/info', [ContactController::class, 'updateInfo'])->name('contact.info.update');
    Route::post('/contact/social', [ContactController::class, 'storeSocial'])->name('contact.social.store');
    Route::put('/contact/social/{socialLink}', [ContactController::class, 'updateSocial'])->name('contact.social.update');
    Route::patch('/contact/social/{socialLink}/toggle', [ContactController::class, 'toggleSocial'])->name('contact.social.toggle');
    Route::delete('/contact/social/{socialLink}', [ContactController::class, 'destroySocial'])->name('contact.social.destroy');
    Route::get('/contact/messages/{message}', [ContactController::class, 'showMessage'])->name('contact.messages.show');
    Route::patch('/contact/messages/{message}/read', [ContactController::class, 'markRead'])->name('contact.messages.read');
    Route::patch('/contact/messages/{message}/archive', [ContactController::class, 'toggleArchive'])->name('contact.messages.archive');
    Route::delete('/contact/messages/{message}', [ContactController::class, 'destroyMessage'])->name('contact.messages.destroy');

    // الإعدادات: صفحة رئيسية + صفحة مستقلة لكل قسم من الأقسام التسعة
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/{section}', [SettingsController::class, 'section'])
        ->whereIn('section', ['general', 'account', 'locale', 'appearance', 'social', 'notifications', 'security', 'seo', 'maintenance'])
        ->name('settings.section');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::put('/settings/general', [SettingsController::class, 'updateGeneral'])->name('settings.general.update');
    Route::put('/settings/account', [SettingsController::class, 'updateAccount'])->name('settings.account.update');
    Route::put('/settings/locale', [SettingsController::class, 'updateLocale'])->name('settings.locale.update');
    Route::put('/settings/appearance', [SettingsController::class, 'updateAppearance'])->name('settings.appearance.update');
    Route::put('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::put('/settings/seo', [SettingsController::class, 'updateSeo'])->name('settings.seo.update');
    Route::put('/settings/maintenance', [SettingsController::class, 'updateMaintenance'])->name('settings.maintenance.update');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');

    // مركز الإشعارات
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::patch('/notifications/{notification}/toggle', [NotificationController::class, 'toggleRead'])->name('notifications.toggle');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // النسخ الاحتياطية والاستعادة الآمنة
    Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups', [BackupController::class, 'store'])->name('backups.store');
    Route::get('/backups/{filename}/download', [BackupController::class, 'download'])->name('backups.download');
    Route::post('/backups/{filename}/restore', [BackupController::class, 'restore'])->name('backups.restore');
    Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');

    // سجل النشاط
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.index');
});

Route::redirect('/dashboard', '/admin');
