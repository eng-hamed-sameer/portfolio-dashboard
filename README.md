# حامد سمير | Hamed Sameer — Personal Portfolio & Admin Dashboard

موقع معرض أعمال شخصي (Portfolio) ثنائي اللغة (**العربية RTL / الإنجليزية LTR**) مع لوحة تحكم إدارية كاملة وآمنة، مبني باستخدام **Laravel 12** و **SQLite**.

## نظرة عامة على الهوية البصرية (Design System)

- **الوضع النهاري (Sage & Cream):** خلفية كريمية `#F5F1E8`، بطاقات `#FFFFFF`، عناوين `#263B35`، أخضر ميرمية أساسي `#789681`، تفاصيل ناعمة `#C6D5C3`، نص ثانوي `#52645A`.
- **الوضع الليلي (Charcoal & Sage):** خلفية فحمية `#171A1D`، قائمة جانبية `#202428`، بطاقات `#252B2D`، حدود `#38413E`، نص أساسي `#F4F6F5`، نص ثانوي `#B9C2BD`، لمسات ميرمية `#91B49A`، أزرار `#789681`.
- **الوضع التلقائي (System Auto):** يتبع تفضيل نظام التشغيل تلقائياً مع حفظ اختيار المستخدم اليدوي في المتصفح.

## التقنيات المستخدمة

- **Backend:** PHP 8.2+ / 8.4, Laravel 12
- **Database:** SQLite (`database/database.sqlite`)
- **Frontend:** Blade Templates, Custom Centralized CSS Variables (`public/css/dashboard.css`), Vanilla JS (`public/js/dashboard.js`)
- **Fonts:** Cairo (Arabic) & Inter (English) with system fallbacks
- **Testing:** PHPUnit 11

## المتطلبات

- PHP `>= 8.2` مع إضافات: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `zip` (للنسخ الاحتياطية)
- Composer `>= 2`

## التثبيت والتشغيل

```bash
# 1) تثبيت الاعتماديات (إذا لم تكن مثبتة)
composer install

# 2) إعداد ملف البيئة (إذا لم يكن موجوداً)
cp .env.example .env
php artisan key:generate

# 3) تشغيل الترحيلات الآمنة (لا تستخدم migrate:fresh على قاعدة بها بيانات!)
php artisan migrate

# 4) تشغيل الخادم المحلي
php artisan serve
```

افتح المتصفح على:
- **الموقع العام:** `http://127.0.0.1:8000/`
- **لوحة التحكم الإدارية:** `http://127.0.0.1:8000/admin` (يتطلب تسجيل الدخول على `/login`)

## إعدادات البيئة (`.env`)

تُضبط متغيرات `APP_URL`, `DB_CONNECTION=sqlite`, `SESSION_DRIVER=database`, `CACHE_STORE=database`.
> **تنبيه أمني:** لا تقم أبداً برفع ملف `.env` أو ملفات النسخ الاحتياطية الخاصة أو كلمات المرور إلى GitHub.

## هيكل المشروع

```text
app/
├── Http/
│   ├── Controllers/         # متحكمات الموقع العام + لوحة التحكم + الإعدادات + الإشعارات + النسخ الاحتياطية + SEO
│   └── Middleware/          # SetLocale (كشف اللغة والمنطقة الزمنية) + CheckMaintenanceMode
├── Models/                  # Profile, Project, ProjectImage, Skill, Education, Experience, Certificate, SocialLink, ContactMessage, AdminNotification, ActivityLog, SiteSetting
├── Services/BackupService.php
└── Support/UploadHelper.php # رفع واستبدال آمن للصور
database/migrations/         # ترحيلات آمنة وإضافية (بدون حذف البيانات الحالية)
lang/ar/ui.php & lang/en/ui.php
public/
├── css/dashboard.css        # نظام التصميم المركزي (Sage & Cream / Charcoal & Sage)
├── js/dashboard.js          # الثيمات، المعاينة، Lightbox، التصفية، التبويبات
└── uploads/                 # الصور المرفوعة (تُدار بأمان)
resources/views/
├── portfolio/               # الموقع العام وصفحة تفاصيل ومعرض كل مشروع
├── layouts/                 # app.blade.php (الإدارة) + public.blade.php (الموقع العام)
├── about/, projects/, skills/, education/, experience/, certificates/
├── contact/, settings/ (9 أقسام منظمة), notifications/, backups/, activity/
└── errors/                  # 404, 500, maintenance
storage/app/private/backups/ # نسخ احتياطية خاصة محمية خارج public
```

## أبرز المميزات

1. **الموقع العام الكامل (`/`)**: Hero بصورة 4×6، نبذة كاملة وأهداف مهنية، مشاريع منشورة فقط مع تصفية حسب التصنيف ومعرض صور Lightbox، مهارات، تعليم، خبرات، شهادات، وتواصل مباشر (واتساب ديناميكي من رقم الهاتف المُعدّ + نموذج تواصل محمي).
2. **الكشف التلقائي عن اللغة**: يكتشف لغة المتصفح في أول زيارة (`ar` => RTL، `en` => LTR، غير مدعومة => العربية)، ويحفظ الاختيار اليدوي في الجلسة والكوكي بحيث لا يُستبدل لاحقاً.
3. **إعدادات منظمة في 9 أقسام**: الهوية العامة، الحساب والمعلومات الشخصية، اللغة والمنطقة الزمنية، المظهر، وسائل التواصل الاجتماعي، الإشعارات والبريد SMTP (مشفّر)، الأمان وكلمة المرور، SEO وSitemap وRobots، وحالة الموقع ووضع الصيانة وترتيب/إظهار الأقسام.
4. **مركز الإشعارات والرسائل**: تبويبات الكل/غير المقروءة/المقروءة/المؤرشفة، بحث، تحديد كمقروءة تلقائياً عند الفتح، أرشفة، حماية Honeypot وRate Limiting ومنع التكرار.
5. **النسخ الاحتياطية والاستعادة**: إنشاء نسخ ZIP تضم SQLite والصور والملفات المهمة داخل `storage/app/private/backups/` مع تحقق تلقائي من بصمة `SHA-256`، وأخذ نسخة أمان قبل أي استعادة.
6. **سجل النشاط**: يوثق الإجراءات المهمة بدون تخزين أي كلمات مرور أو أسرار.

## ملاحظة حول البريد الإلكتروني (SMTP)

يمكن إدخال إعدادات SMTP وتُحفظ كلمة المرور مشفّرة في جدول `site_settings`، لكن الإرسال الفعلي يعتمد على توفر خادم بريد صحيح واختباره. الإشعارات الداخلية داخل لوحة التحكم تعمل دائماً (تُحدّث عند تحميل أو تحديث الصفحة).

## تشغيل الاختبارات

```bash
php artisan test
```

يختبر ملف `tests/Feature/PortfolioDashboardTest.php` الموقع العام، المصادقة، الحماية، العمليات الكاملة CRUD، النشر/الإخفاء، اللغة التلقائية واليدوية، الرسائل والحماية من التكرار والـ Honeypot، الأقسام التسعة للإعدادات، مركز الإشعارات، النسخ الاحتياطية والتحقق من سلامتها، SEO، ووضع الصيانة.
