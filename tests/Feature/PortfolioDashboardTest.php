<?php

namespace Tests\Feature;

use App\Models\AdminNotification;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PortfolioDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::query()->where('email', 'hamed@portfolio.local')->firstOrFail();
    }

    public function test_all_public_multi_page_routes_render_published_content_only(): void
    {
        $publishedProject = Project::query()->firstOrFail();
        $hiddenProject = Project::query()->create([
            'user_id' => $this->admin->id,
            'title_ar' => 'مشروع مخفي للاختبار',
            'title_en' => 'Hidden Secret Project',
            'slug' => 'hidden-secret-project',
            'status' => 'completed',
            'is_published' => false,
        ]);

        SocialLink::query()->where('platform', 'facebook')->update(['url' => '', 'is_active' => false]);

        $publicPages = [
            '/',
            '/about',
            '/projects',
            '/projects/' . $publishedProject->slug,
            '/skills',
            '/education',
            '/experience',
            '/certificates',
            '/contact',
        ];

        $this->withHeaders(['Accept-Language' => 'ar-YE,ar;q=0.9']);
        foreach ($publicPages as $url) {
            $resp = $this->get($url);
            $resp->assertOk();
            $resp->assertSee('lang="ar"', false);
            $resp->assertSee('dir="rtl"', false);
            $resp->assertDontSee('ui.', false);
            // لا يوجد زر تبديل لغة بارز في ترويسة الموقع العام
            $resp->assertDontSee('switch_lang_aria', false);
            if ($url !== '/') {
                $resp->assertSee('back-home-btn', false);
                $resp->assertSee('العودة إلى الرئيسية');
            } else {
                $resp->assertDontSee('back-home-btn', false);
            }
        }

        // التحقق من زر العودة إلى الرئيسية بالإنجليزية أيضاً على جميع الصفحات الفرعية
        $this->get('/locale/en')->assertRedirect();
        foreach ($publicPages as $url) {
            $enResp = $this->get($url);
            $enResp->assertOk()->assertSee('lang="en"', false)->assertSee('dir="ltr"', false);
            if ($url !== '/') {
                $enResp->assertSee('back-home-btn', false)->assertSee('Back to Home');
            }
        }
        $this->get('/locale/ar')->assertRedirect();

        // الصفحة الرئيسية تعرض معاينة ولا تعرض كل الأقسام الكاملة مثل فورم التواصل
        $this->get('/')->assertDontSee('id="pub_sender_name"', false);
        // صفحة /about تعرض السيرة الكاملة والأهداف
        $this->get('/about')->assertSee($publishedProject->user->name ?? 'حامد');
        // صفحة /projects تعرض المشروع المنشور وتخفي غير المنشور
        $this->get('/projects')->assertSee($publishedProject->title_ar)->assertDontSee($hiddenProject->title_ar);
        // صفحة تفاصيل المشروع المنشور تعمل، والمخفي يرجع 404
        $this->get('/projects/' . $publishedProject->slug)->assertOk();
        $this->get('/projects/' . $hiddenProject->slug)->assertNotFound();
    }

    public function test_login_page_shows_without_demo_credentials_and_has_illustration(): void
    {
        $login = $this->get('/login');
        $login->assertOk();
        $login->assertSee('engineer-illustration', false);
        $login->assertDontSee('hamed@portfolio.local', false);
        $login->assertDontSee('ChangeMe123!', false);
        $login->assertDontSee('ui.', false);
    }

    public function test_language_auto_detection_persistence_and_admin_separation(): void
    {
        // 1) أول زيارة بمتصفح إنجليزي => English LTR
        $this->withHeaders(['Accept-Language' => 'en-US,en;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);

        // 2) أول زيارة بلغة غير مدعومة (فرنسي) => العربية RTL افتراضياً
        $this->flushSession();
        $this->withHeaders(['Accept-Language' => 'fr-FR,fr;q=0.9'])
            ->get('/')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false);

        // 3) الاختيار اليدوي للزائر يبقى محفوظاً ولا يُستبدل بلغة المتصفح
        $this->get('/locale/en')->assertRedirect();
        $this->withHeaders(['Accept-Language' => 'ar-YE,ar;q=0.9'])
            ->get('/about')
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false);

        // 4) فصل لغة المدير عن لغة الزائر: المدير يختار العربية للإدارة بينما الزائر يبقى بالإنجليزية
        $this->actingAs($this->admin);
        $this->get('/locale/ar?scope=admin')->assertRedirect();
        $this->get('/admin/settings/locale')->assertOk()->assertSee('lang="ar"', false)->assertSee('dir="rtl"', false);
        $this->get('/about')->assertOk()->assertSee('lang="en"', false)->assertSee('dir="ltr"', false);
    }

    public function test_all_admin_pages_and_nine_settings_pages_render_in_arabic_and_english(): void
    {
        $this->actingAs($this->admin);
        $project = Project::query()->firstOrFail();

        $adminPages = [
            '/admin',
            '/admin/about',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/projects/' . $project->id,
            '/admin/projects/' . $project->id . '/edit',
            '/admin/skills',
            '/admin/education',
            '/admin/experience',
            '/admin/certificates',
            '/admin/contact',
            '/admin/settings',
            '/admin/settings/general',
            '/admin/settings/account',
            '/admin/settings/locale',
            '/admin/settings/appearance',
            '/admin/settings/social',
            '/admin/settings/notifications',
            '/admin/settings/security',
            '/admin/settings/seo',
            '/admin/settings/maintenance',
            '/admin/notifications',
            '/admin/backups',
            '/admin/activity-logs',
        ];

        $this->get('/locale/ar?scope=admin')->assertRedirect();
        foreach ($adminPages as $url) {
            $this->get($url)->assertOk()->assertSee('lang="ar"', false)->assertSee('dir="rtl"', false)->assertDontSee('ui.', false);
        }

        $this->get('/locale/en?scope=admin')->assertRedirect();
        foreach ($adminPages as $url) {
            $this->get($url)->assertOk()->assertSee('lang="en"', false)->assertSee('dir="ltr"', false)->assertDontSee('ui.', false);
        }
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $project = Project::query()->firstOrFail();

        $protected = [
            '/admin',
            '/admin/about',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/projects/' . $project->id . '/edit',
            '/admin/skills',
            '/admin/education',
            '/admin/experience',
            '/admin/certificates',
            '/admin/contact',
            '/admin/settings',
            '/admin/settings/general',
            '/admin/settings/locale',
            '/admin/notifications',
            '/admin/backups',
            '/admin/activity-logs',
        ];

        foreach ($protected as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_authentication_flow_works_safely(): void
    {
        $this->post('/login', [
            'email' => 'hamed@portfolio.local',
            'password' => 'WrongPassword!',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'hamed@portfolio.local',
            'password' => 'ChangeMe123!',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_project_crud_publish_toggle_and_gallery(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/projects', [
            'title_ar' => 'مشروع اختبار',
            'title_en' => 'Test Project Alpha',
            'category' => 'Web App',
            'short_desc_ar' => 'وصف مختصر للاختبار',
            'short_desc_en' => 'Short test description',
            'technologies' => 'Laravel 12, SQLite',
            'status' => 'completed',
            'is_featured' => '1',
            'is_published' => '1',
            'completed_at' => '2026-12-27',
        ])->assertRedirect('/admin/projects');

        $project = Project::query()->where('title_en', 'Test Project Alpha')->firstOrFail();
        $this->assertTrue($project->is_published);

        $this->patch('/admin/projects/' . $project->id . '/toggle-publish')->assertRedirect();
        $this->assertFalse($project->fresh()->is_published);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('gallery_shot.png', $pngBytes);
        $this->post('/admin/projects/' . $project->id . '/images', [
            'gallery_image' => $file,
            'caption_ar' => 'لقطة اختبار',
            'caption_en' => 'Test shot',
        ])->assertRedirect();

        $img = $project->images()->firstOrFail();
        $this->assertFileExists(public_path($img->image_path));

        $this->delete('/admin/projects/' . $project->id . '/images/' . $img->id)->assertRedirect();
        $this->assertDatabaseMissing('project_images', ['id' => $img->id]);

        $this->delete('/admin/projects/' . $project->id)->assertRedirect('/admin/projects');
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }

    public function test_skills_education_experience_certificates_crud_and_publish(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/skills', [
            'name_ar' => 'مهارة اختبار',
            'name_en' => 'Testing Skill',
            'category' => 'tools',
            'proficiency' => 88,
            'is_published' => '1',
        ])->assertRedirect('/admin/skills');
        $skill = Skill::query()->where('name_en', 'Testing Skill')->firstOrFail();
        $this->patch('/admin/skills/' . $skill->id . '/toggle-publish')->assertRedirect();
        $this->assertFalse($skill->fresh()->is_published);
        $this->delete('/admin/skills/' . $skill->id)->assertRedirect('/admin/skills');

        $this->post('/admin/education', [
            'degree_ar' => 'دبلوم تجريبي',
            'degree_en' => 'Test Diploma',
            'institution_ar' => 'مؤسسة',
            'institution_en' => 'Institute',
            'start_year' => 2023,
            'is_current' => '1',
            'is_published' => '1',
        ])->assertRedirect('/admin/education');
        $edu = Education::query()->where('degree_en', 'Test Diploma')->firstOrFail();
        $this->patch('/admin/education/' . $edu->id . '/toggle-publish')->assertRedirect();
        $this->assertFalse($edu->fresh()->is_published);
        $this->delete('/admin/education/' . $edu->id)->assertRedirect('/admin/education');

        $this->post('/admin/experience', [
            'role_ar' => 'مطور تجريبي',
            'role_en' => 'Test Dev',
            'company_ar' => 'شركة',
            'company_en' => 'Company',
            'type' => 'freelance',
            'start_date' => '2026-01-01',
            'is_published' => '1',
        ])->assertRedirect('/admin/experience');
        $exp = Experience::query()->where('role_en', 'Test Dev')->firstOrFail();
        $this->delete('/admin/experience/' . $exp->id)->assertRedirect('/admin/experience');

        $this->post('/admin/certificates', [
            'title_ar' => 'شهادة تجريبية',
            'title_en' => 'Test Cert',
            'issuer_ar' => 'جهة',
            'issuer_en' => 'Issuer',
            'description_ar' => 'وصف الشهادة',
            'is_published' => '1',
        ])->assertRedirect('/admin/certificates');
        $cert = Certificate::query()->where('title_en', 'Test Cert')->firstOrFail();
        $this->delete('/admin/certificates/' . $cert->id)->assertRedirect('/admin/certificates');
    }

    public function test_contact_security_honeypot_duplicate_archive_and_notifications(): void
    {
        $this->post('/contact', [
            '_source' => 'portfolio',
            'website_url' => 'http://spam.example.com',
            'sender_name' => 'Bot',
            'sender_email' => 'bot@spam.test',
            'subject' => 'Spam',
            'message' => 'Buy cheap stuff now!',
        ])->assertRedirect('/contact');
        $this->assertDatabaseMissing('contact_messages', ['sender_email' => 'bot@spam.test']);

        $this->post('/contact', [
            '_source' => 'portfolio',
            'sender_name' => 'أحمد',
            'sender_email' => 'ahmed@example.com',
            'subject' => 'سؤال حول مشروع',
            'message' => 'مرحباً حامد، رسالة اختبار حقيقية.',
        ])->assertRedirect('/contact');

        $msg = ContactMessage::query()->where('sender_email', 'ahmed@example.com')->firstOrFail();
        $this->assertFalse($msg->is_read);
        $this->assertDatabaseHas('admin_notifications', ['contact_message_id' => $msg->id, 'is_read' => false]);

        $this->post('/contact', [
            '_source' => 'portfolio',
            'sender_name' => 'أحمد',
            'sender_email' => 'ahmed@example.com',
            'subject' => 'سؤال حول مشروع',
            'message' => 'مرحباً حامد، رسالة اختبار حقيقية.',
        ])->assertSessionHas('warning');
        $this->assertSame(1, ContactMessage::query()->where('sender_email', 'ahmed@example.com')->count());

        $this->actingAs($this->admin);
        $this->get('/admin/contact/messages/' . $msg->id)->assertOk()->assertSee('أحمد');
        $this->assertTrue($msg->fresh()->is_read);
        $this->assertTrue(AdminNotification::query()->where('contact_message_id', $msg->id)->first()->is_read);

        $this->patch('/admin/contact/messages/' . $msg->id . '/archive')->assertRedirect();
        $this->assertTrue($msg->fresh()->is_archived);
        $this->patch('/admin/contact/messages/' . $msg->id . '/archive')->assertRedirect();
        $this->assertFalse($msg->fresh()->is_archived);

        $this->delete('/admin/contact/messages/' . $msg->id)->assertRedirect('/admin/contact');
    }

    public function test_settings_sections_seo_maintenance_and_backups(): void
    {
        $this->actingAs($this->admin);

        $this->put('/admin/settings/locale', [
            'default_locale' => 'ar',
            'auto_detect_locale' => '1',
            'timezone' => 'Asia/Aden',
            'date_format' => 'Y-m-d',
        ])->assertRedirect('/admin/settings/locale');

        $this->put('/admin/settings/appearance', ['default_theme' => 'system'])->assertRedirect('/admin/settings/appearance');
        $this->assertDatabaseHas('profiles', ['default_theme' => 'system']);

        $this->put('/admin/settings/seo', [
            'seo_title_ar' => 'حامد سمير — معرض الأعمال',
            'seo_title_en' => 'Hamed Sameer — Portfolio',
            'seo_description_ar' => 'وصف اختبار SEO',
        ])->assertRedirect('/admin/settings/seo');
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->get('/robots.txt')->assertOk();

        $this->put('/admin/settings/maintenance', [
            'maintenance_mode' => '1',
            'maintenance_message_ar' => 'تحديث مؤقت للاختبار',
            'sections' => [
                ['key' => 'hero', 'order' => 1, 'visible' => '1'],
                ['key' => 'about', 'order' => 2, 'visible' => '1'],
                ['key' => 'projects', 'order' => 3, 'visible' => '0'],
            ],
        ])->assertRedirect('/admin/settings/maintenance');

        $this->get('/admin')->assertOk();

        $this->post('/logout');
        $this->get('/')->assertStatus(503)->assertSee('تحديث مؤقت للاختبار');

        Profile::query()->first()->update(['maintenance_mode' => false]);
        $this->actingAs($this->admin);

        $backupDir = storage_path('app/private/backups');
        $beforeCount = File::isDirectory($backupDir) ? count(File::files($backupDir)) : 0;
        $this->post('/admin/backups')->assertRedirect('/admin/backups')->assertSessionHas('success');
        $files = File::files($backupDir);
        $this->assertGreaterThan($beforeCount, count($files));

        $newest = collect($files)->sortByDesc(fn ($f) => $f->getMTime())->first();
        if ($newest) {
            $this->delete('/admin/backups/' . $newest->getFilename())->assertRedirect('/admin/backups');
        }
    }
}
