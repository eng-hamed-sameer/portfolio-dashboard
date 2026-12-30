<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'hamed@portfolio.local'],
            [
                'name' => 'حامد سمير | Hamed Sameer',
                'password' => Hash::make('ChangeMe123!'),
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'site_name_ar' => 'حامد سمير',
                'site_name_en' => 'Hamed Sameer',
                'full_name_ar' => 'حامد سمير',
                'full_name_en' => 'Hamed Sameer',
                'title_ar' => 'مطوّر ويب متكامل — Full-Stack Laravel (بيانات تجريبية)',
                'title_en' => 'Full-Stack Laravel Developer (Sample Title)',
                'short_bio_ar' => 'نبذة تجريبية قابلة للتعديل من صفحة الإعدادات. مطوّر شغوف ببناء تطبيقات ويب أنيقة وسريعة باستخدام Laravel والتقنيات الحديثة.',
                'short_bio_en' => 'Editable sample bio from Settings. Passionate developer building clean, fast web applications with Laravel and modern web technologies.',
                'about_ar' => "هذه فقرة تعريفية تجريبية باسم حامد سمير، يمكنك تعديلها بالكامل من صفحة «من أنا» أو «الإعدادات» بعد تسجيل الدخول.\n\nأركز على كتابة كود منظم وقابل للصيانة، وتصميم واجهات واضحة ومريحة للمستخدم باللغتين العربية والإنجليزية.",
                'about_en' => "This is an editable sample bio for Hamed Sameer. You can update it anytime from the About Me or Settings page after signing in.\n\nI focus on clean, maintainable code and accessible bilingual user interfaces in both Arabic and English.",
                'goals_ar' => "نص تجريبي للأهداف المهنية: بناء مشاريع عملية قوية في Laravel، وتطوير مهاراتي في هندسة البرمجيات وتصميم قواعد البيانات وتجربة المستخدم.",
                'goals_en' => "Sample career goals: Build practical production-ready Laravel projects and grow skills in software architecture, database design, and UX.",
                'location_ar' => 'المدينة / الدولة (قابلة للتعديل)',
                'location_en' => 'City / Country (Editable)',
                'availability_ar' => 'متاح لمشاريع وتعاون جديد (تجريبي)',
                'availability_en' => 'Available for new projects (Sample)',
                'email' => 'contact@example.com',
                'phone' => null,
                'years_experience' => 2,
                'default_locale' => 'ar',
                'default_theme' => 'dark',
            ]
        );

        if ($user->projects()->count() === 0) {
            $projects = [
                [
                    'title_ar' => 'نظام إدارة المهام الشخصية (تجريبي)',
                    'title_en' => 'Personal Task Manager (Sample)',
                    'slug' => 'sample-task-manager',
                    'short_desc_ar' => 'تطبيق ويب لتنظيم المهام اليومية والأولويات مع تتبع حالة الإنجاز — مشروع تجريبي.',
                    'short_desc_en' => 'A web app for organizing daily tasks and priorities with progress tracking — sample project.',
                    'description_ar' => "هذا مشروع تجريبي يوضح كيفية عرض مشاريعك داخل لوحة التحكم.\nيمكنك تعديل الوصف والصور والروابط والتقنيات، أو حذف هذا المشروع وإضافة مشاريعك الحقيقية.",
                    'description_en' => "This is a sample project demonstrating how your portfolio projects appear in the dashboard.\nYou can edit its details, image, links, and technologies, or delete it and add your own.",
                    'technologies' => 'Laravel 12, PHP 8.4, SQLite, Blade, CSS3',
                    'project_url' => 'https://example.com',
                    'github_url' => 'https://github.com/example/task-manager',
                    'status' => 'completed',
                    'is_featured' => true,
                    'completed_at' => '2026-10-15',
                    'sort_order' => 1,
                ],
                [
                    'title_ar' => 'منصة إدارة المحتوى والمقالات (تجريبي)',
                    'title_en' => 'Content & Blog Platform (Sample)',
                    'slug' => 'sample-blog-platform',
                    'short_desc_ar' => 'نظام إدارة مقالات وتصنيفات مع لوحة تحكم مبسطة ودعم اللغتين — بيانات تجريبية.',
                    'short_desc_en' => 'A bilingual article and category management system with a clean admin panel — sample data.',
                    'description_ar' => "مشروع تجريبي يبرز إدارة المحتوى باستخدام علاقات Eloquent وعمليات CRUD المحمية.",
                    'description_en' => "A sample project highlighting content management with Eloquent relationships and protected CRUD operations.",
                    'technologies' => 'Laravel, Blade, SQLite, JavaScript',
                    'project_url' => 'https://example.com',
                    'github_url' => null,
                    'status' => 'in_progress',
                    'is_featured' => true,
                    'completed_at' => '2026-11-20',
                    'sort_order' => 2,
                ],
                [
                    'title_ar' => 'لوحة تحكم المعرض الشخصي (تجريبي)',
                    'title_en' => 'Personal Portfolio Dashboard (Sample)',
                    'slug' => 'sample-portfolio-dashboard',
                    'short_desc_ar' => 'لوحة تحكم متكاملة بهوية فحمية وزمردية ودعم الوضعين الليلي والنهاري واللغتين العربية والإنجليزية.',
                    'short_desc_en' => 'An integrated Charcoal & Emerald dashboard with full Dark/Light modes and Arabic/English support.',
                    'description_ar' => "هذه اللوحة الحالية نفسها كنموذج تطبيقي حي لإدارة المشاريع والمهارات والتعليم والخبرات والشهادات والتواصل.",
                    'description_en' => "This live dashboard itself as a practical application for managing projects, skills, education, experience, certificates, and contact links.",
                    'technologies' => 'Laravel 12, PHP 8.4, SQLite, HTML5, CSS3, JS',
                    'project_url' => null,
                    'github_url' => null,
                    'status' => 'completed',
                    'is_featured' => true,
                    'completed_at' => '2026-12-27',
                    'sort_order' => 3,
                ],
            ];

            foreach ($projects as $project) {
                $user->projects()->create($project);
            }
        }

        if ($user->skills()->count() === 0) {
            $skills = [
                ['name_ar' => 'PHP 8', 'name_en' => 'PHP 8', 'category' => 'backend', 'proficiency' => 85, 'sort_order' => 1],
                ['name_ar' => 'Laravel 12', 'name_en' => 'Laravel 12', 'category' => 'backend', 'proficiency' => 82, 'sort_order' => 2],
                ['name_ar' => 'HTML5 & CSS3', 'name_en' => 'HTML5 & CSS3', 'category' => 'frontend', 'proficiency' => 90, 'sort_order' => 3],
                ['name_ar' => 'JavaScript', 'name_en' => 'JavaScript', 'category' => 'frontend', 'proficiency' => 75, 'sort_order' => 4],
                ['name_ar' => 'SQLite / MySQL', 'name_en' => 'SQLite / MySQL', 'category' => 'database', 'proficiency' => 80, 'sort_order' => 5],
                ['name_ar' => 'تصميم واجهات UI/UX', 'name_en' => 'UI/UX Design', 'category' => 'other', 'proficiency' => 78, 'sort_order' => 6],
            ];

            foreach ($skills as $skill) {
                $user->skills()->create($skill);
            }
        }

        if ($user->education()->count() === 0) {
            $user->education()->create([
                'degree_ar' => 'مؤهل جامعي — بيانات تجريبية',
                'degree_en' => 'University Degree — Sample Data',
                'institution_ar' => 'اسم الجامعة (قابل للتعديل)',
                'institution_en' => 'University Name (Editable)',
                'field_ar' => 'تخصص تقنية المعلومات / هندسة البرمجيات',
                'field_en' => 'Information Technology / Software Engineering',
                'description_ar' => 'سجل تعليمي تجريبي يمكنك تعديله أو حذفه من قسم التعليم.',
                'description_en' => 'Sample education record you can edit or delete in the Education section.',
                'start_year' => 2022,
                'end_year' => 2026,
                'is_current' => false,
                'grade' => null,
                'sort_order' => 1,
            ]);
        }

        if ($user->experiences()->count() === 0) {
            $user->experiences()->create([
                'role_ar' => 'مطوّر ويب متدرب (بيانات تجريبية)',
                'role_en' => 'Web Developer Trainee (Sample)',
                'company_ar' => 'جهة تدريب أو عمل (قابلة للتعديل)',
                'company_en' => 'Company or Training Org (Editable)',
                'type' => 'training',
                'location_ar' => 'عن بُعد (تجريبي)',
                'location_en' => 'Remote (Sample)',
                'description_ar' => 'خبرة تجريبية توضّح شكل الخط الزمني للخبرات العملية والتدريبية. عدّلها أو أضف خبراتك الحقيقية.',
                'description_en' => 'Sample experience showing the timeline layout. Update it or add your actual experience.',
                'start_date' => '2025-06-01',
                'end_date' => '2025-12-01',
                'is_current' => false,
                'sort_order' => 1,
            ]);
        }

        if ($user->certificates()->count() === 0) {
            $certificates = [
                [
                    'title_ar' => 'شهادة تطوير تطبيقات Laravel (تجريبية)',
                    'title_en' => 'Laravel Application Development (Sample)',
                    'issuer_ar' => 'منصة تعليمية (قابلة للتعديل)',
                    'issuer_en' => 'Learning Platform (Editable)',
                    'issued_at' => '2026-08-10',
                    'credential_id' => 'SAMPLE-001',
                    'credential_url' => null,
                    'sort_order' => 1,
                ],
                [
                    'title_ar' => 'أساسيات قواعد البيانات وSQL (تجريبية)',
                    'title_en' => 'Databases & SQL Fundamentals (Sample)',
                    'issuer_ar' => 'أكاديمية تدريب (قابلة للتعديل)',
                    'issuer_en' => 'Training Academy (Editable)',
                    'issued_at' => '2026-04-20',
                    'credential_id' => 'SAMPLE-002',
                    'credential_url' => null,
                    'sort_order' => 2,
                ],
            ];

            foreach ($certificates as $certificate) {
                $user->certificates()->create($certificate);
            }
        }

        if ($user->socialLinks()->count() === 0) {
            $links = [
                ['platform' => 'github', 'label_ar' => 'GitHub (رابط تجريبي)', 'label_en' => 'GitHub (Sample)', 'url' => 'https://github.com/example', 'is_active' => true, 'sort_order' => 1],
                ['platform' => 'linkedin', 'label_ar' => 'LinkedIn (رابط تجريبي)', 'label_en' => 'LinkedIn (Sample)', 'url' => 'https://linkedin.com/in/example', 'is_active' => true, 'sort_order' => 2],
                ['platform' => 'email', 'label_ar' => 'البريد الإلكتروني', 'label_en' => 'Email', 'url' => 'mailto:contact@example.com', 'is_active' => true, 'sort_order' => 3],
            ];

            foreach ($links as $link) {
                $user->socialLinks()->create($link);
            }
        }

        if ($user->activityLogs()->count() === 0) {
            ActivityLog::record('created', 'profile', 'تم إعداد لوحة التحكم الخاصة بـ حامد سمير مع بيانات تجريبية.', 'Initialized Hamed Sameer portfolio dashboard with sample data.', $user->id);
            ActivityLog::record('created', 'project', 'تمت إضافة 3 مشاريع تجريبية قابلة للتعديل.', 'Added 3 editable sample projects.', $user->id);
            ActivityLog::record('created', 'skill', 'تمت إضافة 6 مهارات تجريبية في قاعدة بيانات SQLite.', 'Added 6 sample skills to the SQLite database.', $user->id);
        }
    }
}
