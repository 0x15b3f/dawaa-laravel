@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"on-tertiary-container":"#dbd8d7","secondary-fixed-dim":"#ffb4ab","tertiary":"#474646","primary":"#93000b","surface-tint":"#b91c1c","on-background":"#1a1c1d","surface":"#f9f9fa","surface-variant":"#e2e2e3","primary-fixed":"#ffdad6","error":"#ba1a1a","surface-container-highest":"#e2e2e3","inverse-primary":"#ffb4ab","surface-container-low":"#f3f3f4","surface-container":"#eeeeef","on-tertiary-fixed":"#1c1b1b","surface-bright":"#f9f9fa","on-primary-container":"#ffcdc7","secondary-container":"#de2e2c","on-surface-variant":"#5b403d","tertiary-container":"#5f5e5e","on-secondary":"#ffffff","tertiary-fixed-dim":"#c8c6c5","tertiary-fixed":"#e5e2e1","on-tertiary":"#ffffff","surface-container-high":"#e8e8e9","on-secondary-container":"#fffbff","on-primary-fixed-variant":"#93000b","secondary-fixed":"#ffdad6","inverse-on-surface":"#f0f1f2","surface-dim":"#dadadb","background":"#f9f9fa","primary-container":"#b91c1c","surface-container-lowest":"#ffffff","outline-variant":"#e4beb9","on-tertiary-fixed-variant":"#474746","inverse-surface":"#2f3132","on-secondary-fixed-variant":"#93000d","on-secondary-fixed":"#410002","secondary":"#b90c17","on-primary-fixed":"#410002","outline":"#8f6f6c","on-error":"#ffffff","on-primary":"#ffffff","primary-fixed-dim":"#ffb4ab","on-surface":"#1a1c1d","error-container":"#ffdad6","on-error-container":"#93000a"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"space-md":"1rem","space-xs":"0.25rem","gutter-mobile":"1rem","margin-mobile":"1.25rem","space-xl":"2.5rem","space-sm":"0.5rem","margin":"3rem","space-lg":"1.5rem","gutter":"1.5rem"},"fontFamily":{"label-md":["Cairo"],"body-sm":["Cairo"],"display-lg-mobile":["Cairo"],"display-lg":["Cairo"],"headline-sm":["Cairo"],"headline-lg-mobile":["Cairo"],"label-sm":["Cairo"],"label-lg":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"headline-md":["Cairo"],"body-md":["Cairo"]},"fontSize":{"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}]}}}}</script>
@endpush

@section('content')
<aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="h-20 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary font-headline-md text-headline-md shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-normal">بوابة الإدارة المركزية</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs font-label-sm text-label-sm text-outline uppercase tracking-wider">الوحدات الإدارية</div></div><nav class="px-space-sm space-y-1" data-active-classes="bg-primary-container text-on-primary font-label-lg rounded-xl shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-3 transition-all bg-primary-container text-on-primary font-label-lg rounded-xl shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]" data-path="overview" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>لوحة التحكم المركزية</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="users" href="/admin/users"><span class="material-symbols-outlined text-[20px]">group</span><span>إدارة المستخدمين</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pharmacies" href="/pharmacy/inventory"><span class="material-symbols-outlined text-[20px]">medication</span><span>الصيدليات والمخزون</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="licensing" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">verified</span><span>التراخيص والاعتماد</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="audit-logs" href="/pharmacy/reports"><span class="material-symbols-outlined text-[20px]">analytics</span><span>تقارير النظام والنشاط</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="settings" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">tune</span><span>إعدادات المنصة</span></a></nav></div><div class="p-space-md bg-surface-container-low"><div class="bg-surface-container-lowest p-space-sm rounded-xl flex items-center justify-between shadow-[0_1px_4px_-1px_rgba(23,23,23,0.02)]"><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="flex flex-col"><span class="font-label-sm text-label-sm text-on-surface line-clamp-1">المهندس أحمد حسن</span><span class="font-label-sm text-label-sm text-outline text-[10px]">مدير عام المنظومة</span></div></div><a class="p-space-xs rounded-lg text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="login" href="/admin/dashboard" title="تسجيل الخروج"><span class="material-symbols-outlined text-[20px]">logout</span></a></div></div></aside><div class="pr-72 flex flex-col min-h-screen"><header class="fixed top-0 right-72 left-0 h-20 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-space-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm px-space-md py-1.5 rounded-full bg-surface-container-lowest shadow-[0_1px_4px_-1px_rgba(23,23,23,0.02)]"><span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span><span class="font-label-sm text-label-sm text-on-surface-variant">الخوادم تعمل بكفاءة 99.98% • الربط مع الشراء الموحد  نشط</span></div></div><div class="flex items-center gap-space-md"><button class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-primary-container ring-2 ring-surface-container-lowest"></span></button><button class="p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">shield_with_heart</span></button><a class="flex items-center gap-space-xs px-space-md py-2 rounded-xl font-label-md text-label-md text-primary bg-primary-fixed hover:bg-primary-container hover:text-on-primary transition-all" data-path="login" href="/admin/dashboard"><span class="material-symbols-outlined text-[18px]">power_settings_new</span><span>تسجيل الخروج</span></a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex-1 pt-20 bg-background w-full px-space-lg py-space-lg"><div class="flex flex-col w-full space-y-space-lg">
<!-- Top Action & Executive Header Bar -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-space-lg">
<div class="flex flex-col space-y-space-xs max-w-3xl">
<div class="flex items-center gap-space-sm">
<span class="px-space-sm py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
          المركز الوطني للبيانات الصحية
        </span>
<span class="font-label-sm text-label-sm text-outline">رمز المشغّل المعتمد: DWA-EG-9941</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
        لوحة القيادة والرقابة المركزية لمنظومة دوائي
      </h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
        مراقبة الأداء اللحظي، تدفق الوصفات الإلكترونية، وحالة التراخيص والربط الحكومي الموحد (هيئة الدواء المصرية / الشراء الموحد).
      </p>
</div>
<div class="flex flex-wrap items-center gap-space-md">
<!-- Live Heartbeat Indicator -->
<div class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl bg-surface-container-low shadow-sm">
<span class="relative flex h-3 w-3">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-600"></span>
</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-bold">الخدمات السحابية: متصلة 100%</span>
<span class="font-label-sm text-label-sm text-outline text-[11px]">زمن الاستجابة: 42ms • خوادم المنصورة</span>
</div>
</div>
<!-- Export PDF Report Button -->
<button class="flex items-center gap-space-xs px-space-lg py-3 rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-variant transition-all shadow-sm">
<span class="material-symbols-outlined text-[20px] text-tertiary">picture_as_pdf</span>
<span>تقرير الامتثال الدوري</span>
</button>
<!-- Primary Action CTA -->
<button class="flex items-center gap-space-xs px-space-lg py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg hover:bg-surface-tint shadow-md transition-all active:scale-[0.99]">
<span class="material-symbols-outlined text-[20px]">person_add</span>
<span>+ إضافة مستخدم أو جهة طبية</span>
</button>
</div>
</section>
<!-- 5 Executive KPI Highlights Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- KPI 1: Active Users -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-outline">إجمالي المستخدمين النشطين</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">group</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">14,820</span>
<span class="font-label-sm text-label-sm text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-bold">+8.4%</span>
</div>
<div class="mt-space-sm pt-space-xs flex items-center justify-between text-outline font-label-sm text-label-sm">
<span>مرضى: 12,450</span>
<span>أطباء: 1,530</span>
<span>صيادلة: 840</span>
</div>
</div>
</div>
<!-- KPI 2: Prescriptions Processed -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-outline">الوصفات المعالجة اليوم</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">receipt_long</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">1,248</span>
<span class="font-label-sm text-label-sm text-primary font-bold">وصفة</span>
</div>
<div class="mt-space-sm flex items-center gap-space-xs">
<div class="w-full bg-surface-container h-1.5 rounded-full overflow-hidden">
<div class="bg-emerald-600 h-full rounded-full" style="width: 99.2%"></div>
</div>
<span class="font-label-sm text-label-sm text-emerald-700 font-bold whitespace-nowrap">99.2% صرف</span>
</div>
</div>
</div>
<!-- KPI 3: Verified Pharmacies -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-outline">الصيدليات المعتمدة</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">storefront</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-on-surface font-extrabold">350</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-bold">صيدلية نشطة</span>
</div>
<div class="mt-space-sm flex items-center gap-1 font-label-sm text-label-sm text-outline">
<span class="material-symbols-outlined text-[15px] text-primary">location_on</span>
<span>تغطية 14 مدينة رئيسية</span>
</div>
</div>
</div>
<!-- KPI 4: Pending Approvals -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-outline">تراخيص بانتظار الاعتماد</span>
<div class="w-8 h-8 rounded-lg bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[18px]">pending_actions</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-error font-extrabold">7</span>
<span class="font-label-sm text-label-sm text-on-error-container font-bold">طلبات جديدة</span>
</div>
<div class="mt-space-sm font-label-sm text-label-sm text-outline">
<span>تحتاج مطابقة وزارة الصحة المصرية / هيئة الدواء المصرية</span>
</div>
</div>
</div>
<!-- KPI 5: Drug Interactions Prevented -->
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-outline">تعارضات دوائية تم منعها</span>
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[18px]">health_and_safety</span>
</div>
</div>
<div>
<div class="flex items-baseline gap-space-xs">
<span class="font-headline-lg text-headline-lg text-primary font-extrabold">18</span>
<span class="font-label-sm text-label-sm text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-bold">حماية تامة</span>
</div>
<div class="mt-space-sm font-label-sm text-label-sm text-outline">
<span>سلامة المريض صفر أخطاء دوائية</span>
</div>
</div>
</div>
</section>
<!-- Main Multi-Column Monitoring Deck -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left/Center Main Column: Live Operations Stream & Analytical Health (8 Columns) -->
<div class="lg:col-span-8 flex flex-col space-y-space-lg">
<!-- Live Operations Feed Card -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[22px]">dataset</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                سجل العمليات والوصفات الطبية الحية
              </h2>
<p class="font-body-sm text-body-sm text-outline">
                تدفق المعاملات اللحظي عبر الصيدليات، المستشفيات، ومراكز الرعاية
              </p>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">
              تحديث تلقائي: نشط
            </span>
<button class="p-1.5 rounded-lg text-outline hover:text-primary hover:bg-surface-container transition-colors" title="إعادة التحميل">
<span class="material-symbols-outlined text-[18px]">refresh</span>
</button>
</div>
</div>
<!-- Operations Stream Items -->
<div class="space-y-space-sm mt-space-sm">
<!-- Item 1: Dispensed Prescription -->
<div class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">check_circle</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-label-lg text-label-lg text-on-surface font-bold">أحمد عبد الله عبد الرحمن</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-outline">#MED-88402</span>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-sm text-label-sm font-bold">مكتمل ومصادق</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant mt-1">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">store</span>صيدلية صيدلية الشفاء الحديثة (فرع المنصورة)</span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">stethoscope</span>د. محمد مصطفى (استشاري باطنة)</span>
</div>
</div>
</div>
<div class="text-left font-label-sm text-label-sm text-outline shrink-0">
              منذ دقيقتين
            </div>
</div>
<!-- Item 2: Prescription In Prep -->
<div class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">hourglass_top</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-label-lg text-label-lg text-on-surface font-bold">سارة محمد المنصور</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-outline">#MED-88401</span>
<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold">قيد التجهيز والصرف</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant mt-1">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">medication</span>فيتامين د3 - 50,000 وحدة دولية (كوليكالسيفيرول)</span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">local_pharmacy</span>صيدلية الدواء المتميزة</span>
</div>
</div>
</div>
<div class="text-left font-label-sm text-label-sm text-outline shrink-0">
              منذ 6 دقائق
            </div>
</div>
<!-- Item 3: هيئة الدواء المصرية Audit Request -->
<div class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-900 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">policy</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-label-lg text-label-lg text-on-surface font-bold">صيدلية زهرة النيل</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-outline">#LIC-2025-09</span>
<span class="px-2 py-0.5 rounded-full bg-sky-100 text-sky-900 font-label-sm text-label-sm font-bold">تدقيق ترخيص هيئة الدواء المصرية</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant mt-1">
<span>طلب تجديد الترخيص الصيدلي وربط المستودع الذكي بمنصة الشراء الموحد</span>
</div>
</div>
</div>
<div class="text-left font-label-sm text-label-sm text-outline shrink-0">
              منذ 14 دقيقة
            </div>
</div>
<!-- Item 4: Newly Prescribed -->
<div class="p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container transition-all flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-surface-container text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">note_add</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-label-lg text-label-lg text-on-surface font-bold">محمود عبد العزيز إبراهيم</span>
<span class="px-2 py-0.5 rounded-md bg-surface-container font-label-sm text-label-sm text-outline">#MED-88399</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">وصفة جديدة صادرة</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 font-body-sm text-body-sm text-on-surface-variant mt-1">
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">pill</span>أوميبرازول 20 ملغ (كبسولات مقاومة لإفراز الحمض)</span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-tertiary">stethoscope</span>د. محمود الشريف</span>
</div>
</div>
</div>
<div class="text-left font-label-sm text-label-sm text-outline shrink-0">
              منذ 21 دقيقة
            </div>
</div>
</div>
</div>
<!-- Live Throughput Visualization & Regional Load -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm mb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">monitoring</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
                كثافة التدفق اليومي للوصفات والربط
              </h3>
<p class="font-body-sm text-body-sm text-outline">
                توزيع المعالجة عبر الساعات الذروية مقارنة بالحد الأقصى للنظام
              </p>
</div>
</div>
<div class="flex items-center gap-space-md text-label-sm font-label-sm">
<span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-primary"></span>وصفات ناجحة</span>
<span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-surface-variant"></span>فحوصات تعارض</span>
</div>
</div>
<!-- SVG Line Chart Data Visualization (Compact, pure CSS & SVG) -->
<div class="w-full h-48 bg-surface-container-low rounded-xl p-space-md flex flex-col justify-end relative overflow-hidden">
<svg class="w-full h-32 overflow-visible" viewbox="0 0 700 120">
<defs>
<lineargradient id="grad-primary" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#b91c1c" stop-opacity="0.25"></stop>
<stop offset="100%" stop-color="#b91c1c" stop-opacity="0.0"></stop>
</lineargradient>
</defs>
<!-- Background Grid lines -->
<line stroke="#eeeeef" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="20" y2="20"></line>
<line stroke="#eeeeef" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="60" y2="60"></line>
<line stroke="#eeeeef" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="700" y1="100" y2="100"></line>
<!-- Area Fill -->
<polygon fill="url(#grad-primary)" points="0,110 50,95 110,80 170,90 230,60 290,45 350,30 410,40 470,20 530,35 590,15 650,25 700,10 700,120 0,120"></polygon>
<!-- Line Stroke -->
<polyline fill="none" points="0,110 50,95 110,80 170,90 230,60 290,45 350,30 410,40 470,20 530,35 590,15 650,25 700,10" stroke="#b91c1c" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></polyline>
<!-- Key Metric Anchor Dots -->
<circle cx="350" cy="30" fill="#b91c1c" r="4" stroke="#ffffff" stroke-width="2"></circle>
<circle cx="590" cy="15" fill="#93000b" r="5" stroke="#ffffff" stroke-width="2"></circle>
<circle cx="700" cy="10" fill="#b91c1c" r="4" stroke="#ffffff" stroke-width="2"></circle>
</svg>
<div class="flex items-center justify-between text-outline font-label-sm text-label-sm pt-2">
<span>08:00 ص</span>
<span>10:00 ص</span>
<span>12:00 م</span>
<span>02:00 م (الذروة: 310 عملية/د)</span>
<span>04:00 م</span>
<span>06:00 م</span>
<span>الآن</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md mt-space-md">
<div class="p-space-sm bg-surface-container-low rounded-xl">
<span class="font-label-sm text-label-sm text-outline">معدل الفحص الدوائي الفوري</span>
<div class="font-headline-sm text-headline-sm text-on-surface font-extrabold mt-0.5">0.18 ثانية</div>
<span class="font-label-sm text-label-sm text-emerald-700">ضمن المعايير الآمنة العالمية</span>
</div>
<div class="p-space-sm bg-surface-container-low rounded-xl">
<span class="font-label-sm text-label-sm text-outline">حجم البيانات المشفرة اليوم</span>
<div class="font-headline-sm text-headline-sm text-on-surface font-extrabold mt-0.5">4.82 GB</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">تشفير كامل AES-256</span>
</div>
<div class="p-space-sm bg-surface-container-low rounded-xl">
<span class="font-label-sm text-label-sm text-outline">نسبة نجاح تتبع الدواء</span>
<div class="font-headline-sm text-headline-sm text-on-surface font-extrabold mt-0.5">99.98%</div>
<span class="font-label-sm text-label-sm text-emerald-700">تكامل تام مع هيئة الدواء المصرية</span>
</div>
</div>
</div>
</div>
<!-- Right Sidebar Column: Compliance, Gov Integrations & Pending Approvals (4 Columns) -->
<div class="lg:col-span-4 flex flex-col space-y-space-lg">
<!-- Government Systems Integration Status -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-[22px] text-primary">assured_workload</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">حالة الربط والامتثال الحكومي</h3>
</div>
<span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
</div>
<div class="space-y-space-sm">
<!-- هيئة الدواء المصرية Track & Trace -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">verified</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">هيئة الدواء المصرية (نظام الشراء الموحد)</span>
<span class="font-label-sm text-label-sm text-outline">آخر مزامنة: قبل 30 ثانية</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-900 font-label-sm text-label-sm font-bold">متصل</span>
</div>
<!-- وزارة الصحة المصرية Mumaris+ -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">badge</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">التخصصات الصحية (ممارس+)</span>
<span class="font-label-sm text-label-sm text-outline">التحقق من الرخص الطبية</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-900 font-label-sm text-label-sm font-bold">مصرح</span>
</div>
<!--  Nafees -->
<div class="p-space-sm bg-surface-container-low rounded-xl flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">hub</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">منصة  الوطنية ()</span>
<span class="font-label-sm text-label-sm text-outline">تبادل المطالبات والملف الموحد</span>
</div>
</div>
<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-900 font-label-sm text-label-sm font-bold">مطابق</span>
</div>
</div>
<!-- Security & Audit Quick Widget -->
<div class="mt-space-md p-space-sm rounded-xl bg-surface-container text-on-surface flex flex-col space-y-space-xs">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1 font-label-sm text-label-sm font-bold text-primary">
<span class="material-symbols-outlined text-[16px]">security</span>
              التدقيق الأمني السيبراني
            </span>
<span class="font-label-sm text-label-sm text-emerald-700 bg-white px-2 py-0.5 rounded shadow-sm font-bold">آمن 100%</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">
            تم إحباط محاولة دخول غير مصرح بها وحظر عنوان IP تلقائياً (197.234.12.9) قبل 12 دقيقة.
          </p>
</div>
</div>
<!-- Urgent Administrative Actions / Pending Approvals -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">gavel</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">إجراءات اعتماد عاجلة</h3>
</div>
<span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
            3 طلبات تتطلب قرارك
          </span>
</div>
<div class="space-y-space-md">
<!-- Pending Action 1 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col space-y-space-xs">
<div class="flex items-start justify-between">
<div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">د. ريم إبراهيم الجندي</span>
<p class="font-label-sm text-label-sm text-outline">استشارية طب أسرة • مستشفى النيل</p>
</div>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">طبيب جديد</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">رخصة وزارة الصحة المصرية: #3991204 - جرى التحقق الآلي بنجاح</p>
<div class="flex items-center gap-space-xs pt-1">
<button class="flex-1 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-surface-tint transition-colors">
                مراجعة واعتماد
              </button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-variant font-label-sm text-label-sm transition-colors">
                رفض
              </button>
</div>
</div>
<!-- Pending Action 2 -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col space-y-space-xs">
<div class="flex items-start justify-between">
<div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">صيدلية أفق الدواء (فرع 4)</span>
<p class="font-label-sm text-label-sm text-outline">ترخيص صيدلية مجتمعية • الإسكندرية</p>
</div>
<span class="px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant font-label-sm text-label-sm">منشأة جديدة</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">سجل تجاري: 2050119284 • في انتظار موافقة مدير المنصة</p>
<div class="flex items-center gap-space-xs pt-1">
<button class="flex-1 py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-surface-tint transition-colors">
                مراجعة واعتماد
              </button>
<button class="px-3 py-1.5 rounded-lg bg-surface-container text-on-surface-variant hover:bg-surface-variant font-label-sm text-label-sm transition-colors">
                رفض
              </button>
</div>
</div>
</div>
<a class="mt-space-md text-center py-2 rounded-xl bg-surface-container hover:bg-surface-variant text-primary font-label-md text-label-md transition-colors block" href="/admin/dashboard">
          عرض جميع الطلبات المعلقة (7)
        </a>
</div>
</div>
</div>
<!-- Medical Inventory & Critical Alert Oversight Bar -->
<section class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-md mb-space-md pb-space-xs">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">warning_amber</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            التنبيهات السريرية والمخزنية الحرجة للمنصة
          </h3>
<p class="font-body-sm text-body-sm text-outline">
            تنبيهات استباقية للأدوية منخفضة المخزون وحالات التعارض المحظورة قطرياً
          </p>
</div>
</div>
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">التصنيف: أمان المرضى وحماية الإمداد</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
<!-- Alert 1 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="px-2 py-0.5 rounded bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">تعارض دوائي محظور</span>
<span class="font-label-sm text-label-sm text-outline">منذ 34 دقيقة</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">وارفارين + أسبرين عالي الجرعة</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-normal">
            تم اعتراض المحاولة تلقائياً وإخطار الطبيب المعالج عبر رسالة عاجلة، تم تغيير الخطة العلاجية بنجاح.
          </p>
</div>
<div class="mt-space-sm flex items-center gap-space-xs text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>الحالة: تم التدخل الآمن والحفظ</span>
</div>
</div>
<!-- Alert 2 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold">تنبيه نقص مخزون وطني</span>
<span class="font-label-sm text-label-sm text-outline">اليوم 11:20 ص</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">مضاد حيوي أوجمنتين 1 غرام</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-normal">
            المخزون الاحتياطي في المنطقة الشرقية يقترب من الحد الأدنى (18% المتبقي). تم إرسال إشعار للموردين المعتمدين.
          </p>
</div>
<div class="mt-space-sm flex items-center gap-space-xs text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">local_shipping</span>
<span>إعادة التوزيع مجدولة مع هيئة الدواء المصرية</span>
</div>
</div>
<!-- Alert 3 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-label-sm text-on-surface-variant font-bold">شهادة اعتماد أمني</span>
<span class="font-label-sm text-label-sm text-outline">اليوم 09:00 ص</span>
</div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">تجديد شهادة التشفير SSL / EV الطبي</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-normal">
            تمت المصادقة التلقائية لشهادات الأمان عبر المركز الوطني للبيانات والذكاء الاصطناعي بنجاح تام.
          </p>
</div>
<div class="mt-space-sm flex items-center gap-space-xs text-emerald-700 font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">lock</span>
<span>صالحة حتى 2026</span>
</div>
</div>
</div>
</section>
</div>
<script>
  // Simple micro-interaction for dashboard refresh button
  document.addEventListener('DOMContentLoaded', () => {
    const refreshBtn = document.querySelector('button[title="إعادة التحميل"]');
    if (refreshBtn) {
      refreshBtn.addEventListener('click', () => {
        refreshBtn.classList.add('animate-spin');
        setTimeout(() => {
          refreshBtn.classList.remove('animate-spin');
        }, 800);
      });
    }
  });
</script></main><footer class="w-full bg-surface-container-low py-space-md px-space-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col md:flex-row items-center justify-between gap-space-md"><div class="flex flex-wrap items-center gap-space-md text-on-surface-variant font-label-sm text-label-sm"><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">security</span>معايير الأمن السيبراني الصحي</span><span class="text-outline-variant">•</span><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">verified_user</span>الهيئة الوطنية للأمن السيبراني</span><span class="text-outline-variant">•</span><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">sync</span>الربط مع منصة  وهيئة الدواء المصرية</span></div><div class="font-label-sm text-label-sm text-outline">© 2025 منصة دوائي الطبية. جميع الحقوق محفوظة لوزارة الصحة والجهات المعنية.</div></div></footer></div>
@endsection
