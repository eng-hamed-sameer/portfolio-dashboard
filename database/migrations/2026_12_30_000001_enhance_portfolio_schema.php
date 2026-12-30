<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ترقية آمنة وإضافية لقاعدة البيانات (بدون حذف أو مسح أي بيانات أو حقول موجودة).
 * تضيف هذه الهجرة:
 * 1) حقول الإعدادات المتقدمة والـ SEO ووضع الصيانة وترتيب الأقسام في جدول profiles.
 * 2) حالة النشر (is_published) وتصنيف المشاريع ووصف الشهادات.
 * 3) حقول الأرشفة ومنع التكرار في رسائل التواصل contact_messages.
 * 4) جدول صور معرض المشاريع project_images.
 * 5) جدول إشعارات الإدارة admin_notifications.
 * 6) جدول الإعدادات العامة/المشفّرة site_settings (مثل إعدادات SMTP).
 */
return new class extends Migration
{
    public function up(): void
    {
        // --- 1. توسيع جدول profiles ---
        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'site_description_ar')) {
                $table->text('site_description_ar')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'site_description_en')) {
                $table->text('site_description_en')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'logo_path')) {
                $table->string('logo_path')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'favicon_path')) {
                $table->string('favicon_path')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'og_image_path')) {
                $table->string('og_image_path')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'seo_title_ar')) {
                $table->string('seo_title_ar')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'seo_title_en')) {
                $table->string('seo_title_en')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'seo_description_ar')) {
                $table->text('seo_description_ar')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'seo_description_en')) {
                $table->text('seo_description_en')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'timezone')) {
                $table->string('timezone', 64)->default('Asia/Aden');
            }
            if (! Schema::hasColumn('profiles', 'date_format')) {
                $table->string('date_format', 32)->default('Y-m-d');
            }
            if (! Schema::hasColumn('profiles', 'auto_detect_locale')) {
                $table->boolean('auto_detect_locale')->default(true);
            }
            if (! Schema::hasColumn('profiles', 'maintenance_mode')) {
                $table->boolean('maintenance_mode')->default(false);
            }
            if (! Schema::hasColumn('profiles', 'maintenance_message_ar')) {
                $table->text('maintenance_message_ar')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'maintenance_message_en')) {
                $table->text('maintenance_message_en')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'notify_on_message')) {
                $table->boolean('notify_on_message')->default(true);
            }
            if (! Schema::hasColumn('profiles', 'notify_email')) {
                $table->string('notify_email')->nullable();
            }
            if (! Schema::hasColumn('profiles', 'section_settings')) {
                $table->text('section_settings')->nullable();
            }
        });

        // --- 2. توسيع جدول projects ---
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'category')) {
                $table->string('category', 60)->nullable();
            }
            if (! Schema::hasColumn('projects', 'is_published')) {
                $table->boolean('is_published')->default(true);
            }
        });

        // --- 3. توسيع جدول skills ---
        Schema::table('skills', function (Blueprint $table) {
            if (! Schema::hasColumn('skills', 'is_published')) {
                $table->boolean('is_published')->default(true);
            }
        });

        // --- 4. توسيع جدول education ---
        Schema::table('education', function (Blueprint $table) {
            if (! Schema::hasColumn('education', 'is_published')) {
                $table->boolean('is_published')->default(true);
            }
        });

        // --- 5. توسيع جدول experiences ---
        Schema::table('experiences', function (Blueprint $table) {
            if (! Schema::hasColumn('experiences', 'is_published')) {
                $table->boolean('is_published')->default(true);
            }
        });

        // --- 6. توسيع جدول certificates ---
        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'is_published')) {
                $table->boolean('is_published')->default(true);
            }
            if (! Schema::hasColumn('certificates', 'description_ar')) {
                $table->text('description_ar')->nullable();
            }
            if (! Schema::hasColumn('certificates', 'description_en')) {
                $table->text('description_en')->nullable();
            }
        });

        // --- 7. توسيع جدول contact_messages ---
        Schema::table('contact_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('contact_messages', 'is_archived')) {
                $table->boolean('is_archived')->default(false);
            }
            if (! Schema::hasColumn('contact_messages', 'archived_at')) {
                $table->timestamp('archived_at')->nullable();
            }
            if (! Schema::hasColumn('contact_messages', 'submission_hash')) {
                $table->string('submission_hash', 64)->nullable()->index();
            }
            if (! Schema::hasColumn('contact_messages', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
        });

        // --- 8. جدول صور معرض المشاريع (علاقة One-to-Many مع projects) ---
        if (! Schema::hasTable('project_images')) {
            Schema::create('project_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
                $table->string('image_path');
                $table->string('caption_ar', 200)->nullable();
                $table->string('caption_en', 200)->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // --- 9. جدول إشعارات الإدارة ---
        if (! Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('contact_message_id')->nullable()->constrained('contact_messages')->nullOnDelete();
                $table->string('type', 40)->default('system'); // message | backup | system
                $table->string('title_ar', 180);
                $table->string('title_en', 180);
                $table->text('body_ar')->nullable();
                $table->text('body_en')->nullable();
                $table->string('link_url', 300)->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        // --- 10. جدول الإعدادات الإضافية (مع دعم التشفير لكلمة مرور SMTP) ---
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->boolean('is_encrypted')->default(false);
                $table->timestamps();
            });
        }

        // --- 11. ضمان وجود حسابات التواصل الموثّقة فقط دون اختلاق روابط ---
        $firstUser = DB::table('users')->orderBy('id')->first();
        if ($firstUser && Schema::hasTable('social_links')) {
            $now = now();
            $profile = DB::table('profiles')->first();
            $phoneDigits = preg_replace('/\D+/', '', (string) ($profile->phone ?? '774284681'));
            if (strlen($phoneDigits) === 9 && str_starts_with($phoneDigits, '7')) {
                $waNumber = '967' . $phoneDigits;
            } else {
                $waNumber = $phoneDigits ?: '967774284681';
            }

            if (! DB::table('social_links')->where('platform', 'whatsapp')->exists()) {
                DB::table('social_links')->insert([
                    'user_id' => $firstUser->id,
                    'platform' => 'whatsapp',
                    'label_ar' => 'واتساب',
                    'label_en' => 'WhatsApp',
                    'url' => 'https://wa.me/' . $waNumber,
                    'is_active' => true,
                    'sort_order' => 10,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if (! DB::table('social_links')->where('platform', 'instagram')->exists()) {
                DB::table('social_links')->insert([
                    'user_id' => $firstUser->id,
                    'platform' => 'instagram',
                    'label_ar' => 'eng_hamed7',
                    'label_en' => 'eng_hamed7',
                    'url' => 'https://instagram.com/eng_hamed7',
                    'is_active' => true,
                    'sort_order' => 11,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if (! DB::table('social_links')->where('platform', 'facebook')->exists()) {
                // نُبقي الرابط فارغاً ومعطّلاً حتى يُدخله صاحب الموقع بنفسه (عدم اختلاق رابط).
                DB::table('social_links')->insert([
                    'user_id' => $firstUser->id,
                    'platform' => 'facebook',
                    'label_ar' => 'حامد سمير العبسي',
                    'label_en' => 'حامد سمير العبسي',
                    'url' => '',
                    'is_active' => false,
                    'sort_order' => 12,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('admin_notifications');
        Schema::dropIfExists('project_images');

        Schema::table('contact_messages', function (Blueprint $table) {
            foreach (['is_archived', 'archived_at', 'submission_hash', 'ip_address'] as $col) {
                if (Schema::hasColumn('contact_messages', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            foreach (['is_published', 'description_ar', 'description_en'] as $col) {
                if (Schema::hasColumn('certificates', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('experiences', function (Blueprint $table) {
            if (Schema::hasColumn('experiences', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });

        Schema::table('education', function (Blueprint $table) {
            if (Schema::hasColumn('education', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });

        Schema::table('skills', function (Blueprint $table) {
            if (Schema::hasColumn('skills', 'is_published')) {
                $table->dropColumn('is_published');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            foreach (['category', 'is_published'] as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('profiles', function (Blueprint $table) {
            $cols = [
                'site_description_ar', 'site_description_en', 'logo_path', 'favicon_path',
                'og_image_path', 'seo_title_ar', 'seo_title_en', 'seo_description_ar',
                'seo_description_en', 'timezone', 'date_format', 'auto_detect_locale',
                'maintenance_mode', 'maintenance_message_ar', 'maintenance_message_en',
                'notify_on_message', 'notify_email', 'section_settings',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('profiles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
