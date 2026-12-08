# دوائي — Laravel 12 + Blade + MySQL

تحويل صفحات مشروع «دوائي» (23 صفحة HTML) إلى تطبيق Laravel 12 بنفس التصميم العربي RTL،
مع باك إند حقيقي لتسجيل الدخول وإنشاء الحساب، وبوابة منفصلة لكل دور، وربط الجداول بقاعدة MySQL.

## المتطلبات

- PHP 8.2 أو أحدث مع الإضافات: mbstring، openssl، pdo_mysql، fileinfo، tokenizer، xml، ctype، json
- Composer 2
- MySQL 8.0+ أو MariaDB 10.6+

## التشغيل خطوة بخطوة

```bash
# 1) تثبيت الحزم
composer install

# 2) ملف البيئة ومفتاح التطبيق
cp .env.example .env
php artisan key:generate

# 3) بيانات قاعدة البيانات في .env
#    DB_DATABASE=dawaa_db  DB_USERNAME=...  DB_PASSWORD=...

# 4) الجداول + البيانات التجريبية
php artisan migrate --seed

# 5) التشغيل
php artisan serve
# افتح http://127.0.0.1:8000
```

## حسابات جاهزة بعد `migrate --seed`

كل الحسابات كلمة مرورها: `Dawaa@2026`

| الدور | بيانات الدخول | البوابة |
|---|---|---|
| مسؤول النظام | `DW-0001` أو `admin@dawaa.local` | `/login/admin` |
| طبيب | `88402` أو `01000000002` | `/login/doctor` |
| طبيب | `88403` أو `01000000003` | `/login/doctor` |
| صيدلية | `PH-4491` أو `01234567890` | `/login/pharmacy` |
| صيدلية | `PH-4492` أو `01234567891` | `/login/pharmacy` |
| مريض | `ahmed@dawaa.local` أو `01012345678` | `/login/patient` |
| مريض | `sara@dawaa.local` | `/login/patient` |
| مريض | `mahmoud@dawaa.local` | `/login/patient` |

**غيّر كلمات المرور دي قبل أي استخدام حقيقي.**

## تسجيل الدخول وإنشاء الحساب

- الدخول بقيمة واحدة (`identifier`) يقبل: البريد الإلكتروني، أو رقم الهاتف المصري (01xxxxxxxxx)، أو رقم الترخيص (`88402` للطبيب، `PH-4491` للصيدلية، `DW-0001` للإدارة).
- كل بوابة تقبل حساب دورها فقط؛ حساب المريض لا يدخل من بوابة الطبيب والعكس.
- كلمة المرور متخزنة Hash (bcrypt)، والجلسة عبر Laravel session، ومحاولات الدخول محدودة (6 محاولات/دقيقة).
- الحساب الموقوف لا يستطيع الدخول حتى لو كلمة المرور صحيحة.
- إنشاء الحساب من `/register` للمريض: اسم + بريد + هاتف مصري + كلمة مرور وتأكيدها، وينشئ ملف طبي فارغ وإشعار ترحيب ويسجّل الدخول تلقائياً.
- الأدوار الأخرى (طبيب/صيدلية/إدارة) ينشئها المسؤول من `/admin/users`.
- أي حساب يدخل صفحة ليست من دوره يرجع له 403.

## بنية المشروع

```
app/Http/Controllers/Auth/          LoginController (4 بوابات) + RegisterController
app/Http/Controllers/Patient/       الطلبات، الأدوية، الملف الشخصي، الإشعارات
app/Http/Controllers/Doctor/        المرضى والوصفات الطبية
app/Http/Controllers/Pharmacy/      الطلبات، المخزون، التقارير
app/Http/Controllers/Admin/         المستخدمون وحالاتهم
app/Http/Middleware/EnsureUserRole  حماية المسارات بالدور
app/Models/                         13 موديل (User, Order, Prescription, Medicine ...)
database/migrations/                 مخطط دوائي كامل في مايجريشن واحد
database/seeders/                   بيانات مصرية تجريبية (أدوية، صيدليات، طلبات، وصفات)
resources/views/pages/              23 صفحة Blade محوّلة من HTML الأصلي
resources/views/auth/               4 بوابات دخول + إنشاء حساب
public/assets/js/tailwind.js        نسخة محلية من Tailwind CDN (بدون اعتماد على الإنترنت)
```

## الصفحات

| المسار | الصفحة |
|---|---|
| `/` | بوابات المنظومة الأربع |
| `/login/{patient,doctor,pharmacy,admin}` | دخول كل دور |
| `/register` | إنشاء حساب مريض |
| `/patient/home` | الرئيسية |
| `/patient/search` | البحث عن دواء |
| `/patient/medicines/{id}` | تفاصيل دواء والصيدليات المتوفرة |
| `/patient/orders` , `/patient/orders/new` , `/patient/orders/{id}` | الطلبات وإنشاء طلب وتفاصيله |
| `/patient/notifications` , `/patient/profile` | الإشعارات والملف الشخصي |
| `/doctor/dashboard` , `/doctor/patients` , `/doctor/patients/{id}` | لوحة الطبيب وسجل المرضى والملف الطبي والوصفة |
| `/pharmacy/dashboard` , `/pharmacy/orders` , `/pharmacy/inventory` , `/pharmacy/reports` | لوحة الصيدلية والطلبات والمخزون والتقارير |
| `/admin/dashboard` , `/admin/users` | لوحة الإدارة وإدارة المستخدمين |

## قاعدة البيانات

- `users` (role: patient/doctor/pharmacy/admin، status: active/pending/suspended، login بـ email أو phone أو license_no)
- `patient_profiles` , `patient_addresses` , `doctors` , `pharmacies`
- `medicines` , `pharmacy_stocks` (سعر وكمية لكل صيدلية، unique على الصيدلية+الدواء)
- `orders` , `order_items` , `order_status_history` (كل تغيير حالة يتسجل)
- `prescriptions` , `prescription_items`
- `notifications`

قواعد مطبقة في الباك إند:
- إنشاء الطلب داخل Transaction مع `lockForUpdate` على صف المخزون، ورفض الطلب لو الكمية غير كافية.
- حالات الطلب بتتحرك بالترتيب: جديد ← قيد المراجعة ← قيد التجهيز ← جاهز للصرف ← تم التسليم، وأي قفز غير مسموح.
- الصيدلية لا تقدر تلمس طلب صيدلية تانية، والمريض لا يفتح طلب غيره.
- الوصفة بترفض لو المريض عنده حساسية مسجلة من الدواء (زي الأموكسيسيلين).
- الإدارة لا تقدر توقف حسابها هي.

## الاختبارات

```bash
php artisan test
```

17 اختبار Feature: تسجيل ودخول كل دور، رفض البوابة الغلط، الحساب الموقوف، حماية المسارات،
رندر كل صفحة لكل دور، إنشاء طلب وحجز المخزون، رفض الكمية الناقصة، انتقالات حالة الطلب،
حظر الوصفة بالحساسية، وإنشاء مستخدم من الإدارة.

## ملاحظات

- التصميم مأخوذ من صفحات HTML الأصلية كما هي (نفس الـ Tailwind config لكل صفحة)، والـ CSS والخطوط زي الأصل.
- اللوحات الأربعة (المريض، الطبيب، الصيدلية، الإدارة) مربوطة بالبيانات الحقيقية: كل الأرقام والعدادات والقوائم بتتحسب من قاعدة البيانات، بما فيها صفحة طلبات الصيدلية والفلاتر بتاعتها، وقائمة الطلبات والوصفات في لوحة الإدارة، والمخزون المنخفض، ومخطط الطلبات الأسبوعي.
- الصور: كل الصور والشعارات محلية في `public/assets` (شعار دوائي، أفاتار، صورة بديلة) ومفيش أي رابط خارجي، فمفيش صور مكسورة.
- لسه محتاجة ربط بالبيانات: صفحة الملف الطبي للمريض (`patient-profile`)، وسجل المريض عند الطبيب (`doctor-medical-record`)، وصفحة تفاصيل الطلب (`patient-order-details`) — دول لسه محتوى تجريبي ثابت.

## بيئة التحقق

- PHP 8.4.8، Laravel 12، MySQL 8.0.46 (mysqld من حزمة Ubuntu jammy على datadir في `/tmp`).
- `php artisan migrate:fresh --seed` بيشتغل على MySQL من غير أخطاء، وبيزرع 8 مستخدمين و12 دواء و3 طلبات ووصفتين.
- `php artisan test` على MySQL: 17 اختبار ناجح (93 assertion).
- كل الصفحات الـ23 اتفتحت على MySQL من غير صور مكسورة (اتفحصت آلياً في المتصفح).
- الدفع مجرد اختيار (كاش/أونلاين) ولا يوجد تحصيل حقيقي، ولا تكامل خرائط أو SMS.
