@extends('layouts.dawaa')

@section('body_class', 'bg-surface text-on-surface font-body-md text-body-md min-h-screen antialiased selection:bg-primary-fixed selection:text-on-primary-fixed')
@push('head')
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "tertiary-container": "#5f5e5e", "surface-dim": "#dadadb", "surface": "#f9f9fa", "surface-variant": "#e2e2e3", "primary-container": "#b91c1c", "outline-variant": "#e4beb9", "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#474746", "inverse-on-surface": "#f0f1f2", "outline": "#8f6f6c", "on-tertiary-container": "#dbd8d7", "primary": "#93000b", "secondary-fixed-dim": "#ffb4ab", "on-secondary-container": "#fffbff", "tertiary-fixed-dim": "#c8c6c5", "primary-fixed": "#ffdad6", "on-error": "#ffffff", "surface-bright": "#f9f9fa", "secondary-container": "#de2e2c", "inverse-surface": "#2f3132", "on-primary-fixed-variant": "#93000b", "on-secondary-fixed-variant": "#93000d", "tertiary": "#474646", "on-surface": "#1a1c1d", "on-secondary-fixed": "#410002", "surface-container-high": "#e8e8e9", "on-surface-variant": "#5b403d", "on-error-container": "#93000a", "error": "#ba1a1a", "on-tertiary-fixed": "#1c1b1b", "on-primary": "#ffffff", "surface-container-lowest": "#ffffff", "secondary-fixed": "#ffdad6", "inverse-primary": "#ffb4ab", "background": "#f9f9fa", "on-primary-fixed": "#410002", "on-primary-container": "#ffcdc7", "error-container": "#ffdad6", "surface-container-highest": "#e2e2e3", "primary-fixed-dim": "#ffb4ab", "surface-container": "#eeeeef", "on-tertiary": "#ffffff", "tertiary-fixed": "#e5e2e1", "secondary": "#b90c17", "surface-container-low": "#f3f3f4", "on-background": "#1a1c1d", "surface-tint": "#b91c1c" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "gutter-mobile": "1rem", "space-md": "1rem", "space-xl": "2.5rem", "margin": "3rem", "margin-mobile": "1.25rem", "space-lg": "1.5rem", "gutter": "1.5rem", "space-xs": "0.25rem", "space-sm": "0.5rem" }, "fontFamily": { "label-sm": ["Cairo"], "headline-md": ["Cairo"], "headline-lg": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"], "headline-sm": ["Cairo"], "body-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "body-md": ["Cairo"], "label-md": ["Cairo"], "headline-lg-mobile": ["Cairo"] }, "fontSize": { "label-sm": ["11px", { "lineHeight": "16px", "fontWeight": "700" }], "headline-md": ["24px", { "lineHeight": "34px", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "42px", "fontWeight": "700" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "fontWeight": "800" }], "headline-sm": ["20px", { "lineHeight": "30px", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "30px", "fontWeight": "500" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "fontWeight": "800" }], "body-sm": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "body-md": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "fontWeight": "700" }] } } } };</script>
@endpush

@section('content')
<header class="fixed top-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-margin flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-xl"><a class="flex items-center gap-space-sm focus:outline-none" data-path="doctor-dashboard" href="/doctor/dashboard"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><span class="material-symbols-outlined text-on-primary text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">بوابة الطبيب المعتمد</span></div></a><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-surface-container text-primary font-bold rounded-lg"><a aria-current="page" class="px-space-md py-space-sm transition-colors bg-surface-container text-primary font-bold rounded-lg" data-path="doctor-dashboard" href="/doctor/dashboard">لوحة التحكم</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="patients-list" href="/doctor/patients">قائمة المرضى</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="medical-records" href="/doctor/patients">الملفات الطبية</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg flex items-center gap-space-xs" data-path="notifications-prescriptions" href="/doctor/patients">الإشعارات والوصفات</a></nav></div><div class="flex items-center gap-space-md"><div class="relative"><button aria-label="التنبيهات السريرية" class="w-10 h-10 rounded-xl bg-surface-container-low hover:bg-surface-container hover:text-on-surface text-on-surface-variant flex items-center justify-center transition-colors relative" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-secondary"></span></button></div><div class="h-8 w-px bg-surface-container-high hidden sm:block"></div><div class="flex items-center gap-space-sm bg-surface-container-low px-space-sm py-space-xs rounded-xl"><div class="relative"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-surface-container-lowest"></span></div><div class="hidden md:flex flex-col"><div class="flex items-center gap-space-xs"><span class="font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-emerald-600 bg-emerald-50 px-1 rounded">متصل</span></div><span class="font-label-sm text-label-sm text-on-surface-variant">استشاري باطنة</span></div></div><a class="flex items-center gap-space-xs text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md" data-path="doctor-login" href="/doctor/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]"><div class="max-w-[1280px] mx-auto px-margin py-space-lg"><div class="flex flex-col w-full gap-space-xl">
<!-- Top Welcome & Status Banner -->
<section class="relative overflow-hidden rounded-2xl bg-surface-container-lowest shadow-sm p-space-lg md:p-space-xl">
<div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="relative flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
<div class="flex flex-col gap-space-xs max-w-2xl">
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[18px]">verified</span>
</span>
<span class="font-label-md text-label-md text-primary font-bold">بوابة الاستشاري المعتمدة</span>
<span class="text-surface-dim font-bold">•</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">الرمز المهني: MED-EG-4491</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
          مرحباً {{ auth()->user()->name }} 👋
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant">
          استشاري الأمراض الباطنية والجهاز الهضمي — مستشفى الرعاية عمر لطفي بالمنصورة
        </p>
<div class="flex flex-wrap items-center gap-space-md pt-space-xs text-on-surface-variant">
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-space-xs rounded-xl">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-md text-label-md text-on-surface font-semibold">العيادة الإلكترونية:</span>
<span class="font-label-md text-label-md text-emerald-700 font-medium">نشطة وتستقبل الاستشارات والوصفات</span>
</div>
<div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
<span>الأربعاء، 24 أكتوبر 2024</span>
</div>
</div>
</div>
<!-- Quick Action CTAs -->
<div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-stretch gap-space-sm w-full lg:w-auto">
<button class="inline-flex items-center justify-center gap-space-xs bg-primary hover:bg-secondary-container text-on-primary px-space-lg py-space-md rounded-xl shadow-sm transition-all duration-200 font-label-lg text-label-lg active:scale-[0.98]" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span>+ مريض جديد أو وصفة طبية</span>
</button>
<button class="inline-flex items-center justify-center gap-space-xs bg-surface-container hover:bg-surface-container-high text-on-surface px-space-lg py-space-md rounded-xl transition-all duration-200 font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[20px]">manage_search</span>
<span>البحث في السجلات الطبية</span>
</button>
</div>
</div>
</section>
<!-- Clinical Metric Cards (Clean & Relaxed 4-Column Grid) -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<!-- Stat 1 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-space-md group">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">إجمالي المرضى المسجلين</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center group-hover:bg-primary-fixed transition-colors">
<span class="material-symbols-outlined text-[22px]">patient_list</span>
</div>
</div>
<div>
<div class="font-display-lg text-display-lg text-on-surface font-extrabold leading-none">{{ number_format($totalPatients) }}</div>
<p class="font-label-sm text-label-sm text-emerald-700 mt-space-xs flex items-center gap-space-xs font-semibold">
<span class="material-symbols-outlined text-[16px]">trending_up</span>
<span>متابعة نشطة تحت الإشراف المباشر</span>
</p>
</div>
</div>
<!-- Stat 2 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-space-md group">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">الوصفات المعتمدة أسبوعياً</span>
<div class="w-10 h-10 rounded-xl bg-surface-container-low text-primary flex items-center justify-center group-hover:bg-primary-fixed transition-colors">
<span class="material-symbols-outlined text-[22px]">prescriptions</span>
</div>
</div>
<div>
<div class="font-display-lg text-display-lg text-on-surface font-extrabold leading-none">{{ number_format(auth()->user()->prescriptionsAsDoctor()->count()) }}</div>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-space-xs flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>وصفات دوائية رقمية موثقة</span>
</p>
</div>
</div>
<!-- Stat 3 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-space-md group">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">فحوصات قيد المراجعة</span>
<div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">pending_actions</span>
</div>
</div>
<div>
<div class="font-display-lg text-display-lg text-on-surface font-extrabold leading-none">{{ number_format(auth()->user()->prescriptionsAsDoctor()->where('status', 'sent')->count()) }}</div>
<p class="font-label-sm text-label-sm text-amber-800 mt-space-xs flex items-center gap-space-xs font-semibold">
<span class="material-symbols-outlined text-[16px]">schedule</span>
<span>حالات بحاجة لتدقيق مخبري فوري</span>
</p>
</div>
</div>
<!-- Stat 4 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-space-md group">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">استفسارات صيدلانية</span>
<div class="w-10 h-10 rounded-xl bg-red-50 text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">medication_liquid</span>
</div>
</div>
<div>
<div class="font-display-lg text-display-lg text-primary font-extrabold leading-none">{{ number_format(\App\Models\Medicine::count()) }}</div>
<p class="font-label-sm text-label-sm text-primary mt-space-xs flex items-center gap-space-xs font-semibold">
<span class="material-symbols-outlined text-[16px]">warning</span>
<span>تنبيه حول تعارض وتوافق دوائي</span>
</p>
</div>
</div>
</section>
<!-- Main Content Mosaic: Clinical Caseload & Action Sidebar -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Recent Patients Caseload (8 Columns) -->
<section class="lg:col-span-8 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="w-2.5 h-6 rounded-full bg-primary inline-block"></span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            آخر المرضى الذين تم التعامل معهم
          </h2>
</div>
<a class="font-label-md text-label-md text-primary hover:text-secondary-container font-bold flex items-center gap-space-xs transition-colors" href="/doctor/patients">
<span>عرض جميع المرضى</span>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</a>
</div>
<!-- Patient Cards Stack -->
<div class="flex flex-col gap-space-md">
<!-- Patient 1: Ahmed Al-Salem (Flagship Case) -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-low">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center font-headline-sm text-headline-sm font-bold text-primary">
                أ
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs flex-wrap">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">أحمد عبد الله عبد الرحمن</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">MED-88402</span>
<span class="px-space-xs py-0.5 rounded-full bg-red-50 text-primary font-label-sm text-label-sm font-bold">فصيلة O+</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">34 سنة • مراجع عيادة افتراضية</span>
</div>
</div>
<div class="flex items-center gap-space-xs self-start sm:self-center">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-amber-50 text-amber-800 font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                قيد المتابعة النشطة
              </span>
</div>
</div>
<!-- Clinical Grid Details -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md bg-surface-container-low/60 p-space-md rounded-xl">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">آخر تشخيص سريري:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">stethoscope</span>
                التهاب اللوزتين الحاد (Acute Tonsillitis)
              </p>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">الوصفة والخطة العلاجية:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">medication</span>
                أوجمنتين 1 جم (Augmentin) — كل 12 ساعة
              </p>
</div>
</div>
<!-- Card Action Triggers -->
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-emerald-600">verified</span>
<span>تم التحقق من الحساسية والموانع الدوائية</span>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">folder_shared</span>
<span>عرض الملف الطبي الكامل</span>
</button>
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-primary text-on-primary hover:bg-secondary-container font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">edit_note</span>
<span>تعديل الخطة العلاجية</span>
</button>
</div>
</div>
</div>
<!-- Patient 2: سارة محمود -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-low">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center font-headline-sm text-headline-sm font-bold text-primary">
                س
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs flex-wrap">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">سارة محمد المنصور</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">MED-91204</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-bold">فصيلة A+</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">29 سنة • مراجعة دورية</span>
</div>
</div>
<div class="flex items-center gap-space-xs self-start sm:self-center">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-emerald-50 text-emerald-800 font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                مستقرة وتحت التحسن
              </span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md bg-surface-container-low/60 p-space-md rounded-xl">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">آخر تشخيص سريري:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">bloodtype</span>
                فقر دم ناتج عن نقص الحديد (Iron Deficiency)
              </p>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">الخطة العلاجية:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">vaccines</span>
                مكملات فيروجلوبين + فيتامين ج بجرعة يومية
              </p>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">event_repeat</span>
<span>إعادة التحليل المخبري بعد أسبوعين</span>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">folder_shared</span>
<span>عرض الملف الطبي الكامل</span>
</button>
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">tune</span>
<span>تعديل الخطة العلاجية</span>
</button>
</div>
</div>
</div>
<!-- Patient 3: Fahad Al-Otaibi -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-200 flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-sm border-b border-surface-container-low">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center font-headline-sm text-headline-sm font-bold text-primary">
                ف
              </div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs flex-wrap">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">محمود إبراهيم</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">MED-77310</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-bold">فصيلة B+</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">48 سنة • متابعة الجهاز الهضمي</span>
</div>
</div>
<div class="flex items-center gap-space-xs self-start sm:self-center">
<span class="inline-flex items-center gap-1 px-space-sm py-1 rounded-full bg-blue-50 text-blue-800 font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                مراجعة بعد المنظار
              </span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md bg-surface-container-low/60 p-space-md rounded-xl">
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">آخر تشخيص سريري:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">healing</span>
                عسر هضم وارتجاع معدي مريئي (GERD)
              </p>
</div>
<div class="flex flex-col gap-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">الدواء المعتمد:</span>
<p class="font-body-md text-body-md text-on-surface font-semibold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-primary">pill</span>
                أوميبرازول 20 ملغ (Omeprazole) قبل الإفطار
              </p>
</div>
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">health_and_safety</span>
<span>خطة حمية غذائية منخفضة الحموضة مفعلة</span>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">folder_shared</span>
<span>عرض الملف الطبي الكامل</span>
</button>
<button class="flex-1 sm:flex-initial px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" type="button">
<span class="material-symbols-outlined text-[18px]">edit_note</span>
<span>تعديل الخطة العلاجية</span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- Sidebar: Critical Alerts, Pharmacy Sync & Quick Agenda (4 Columns) -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg w-full">
<!-- Clinical Alerts & Pharmacy Feed -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">notification_important</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">التنبيهات السريرية</h3>
</div>
<span class="px-space-xs py-0.5 rounded-full bg-red-100 text-primary font-label-sm text-label-sm font-bold">2 جديدة</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Safety Contraindication Alert -->
<div class="p-space-md rounded-xl bg-red-50/70 flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">error</span>
                تحذير حساسية وموانع استعمال
              </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">منذ 25 دقيقة</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface font-medium leading-relaxed">
              تنبيه حرج: تم تسجيل حساسية للبنسلين للمريض <strong class="text-primary font-bold">أحمد عبد الله عبد الرحمن</strong> عند التدقيق الصيدلاني المتقاطع.
            </p>
<div class="pt-space-xs flex justify-end">
<button class="text-primary font-label-sm text-label-sm font-bold hover:underline" type="button">
                مراجعة التعارض والبدائل المتاحة ←
              </button>
</div>
</div>
<!-- Pharmacy Fulfillment Notice -->
<div class="p-space-md rounded-xl bg-emerald-50/70 flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-emerald-800 font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-emerald-600">local_pharmacy</span>
                صيدلية صيدلية الشفاء الحديثة (الفرع الطبي)
              </span>
<span class="font-label-sm text-label-sm text-on-surface-variant">منذ ساعتين</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface leading-relaxed">
              تم صرف وصفة الأوجمنتين 1 جم بنجاح وإيصالها للمريض <span class="font-semibold">أحمد عبد الله عبد الرحمن</span> عبر المندوب الطبي المعتمد.
            </p>
<div class="pt-space-xs flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>رقم الإذن: RX-9941</span>
<span class="text-emerald-700 font-bold">مكتمل</span>
</div>
</div>
</div>
</div>
<!-- Quick Clinic Schedule & Consultations Widget -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-on-surface text-[22px]">calendar_month</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">مواعيد اليوم القادمة</h3>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">3 استشارات متبقية</span>
</div>
<div class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary font-bold font-label-md text-label-md">
                12:30
              </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">ريما عبد الرحمن خليل</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">استشارة متابعة جرعات القولون</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[20px]">videocam</span>
</div>
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary font-bold font-label-md text-label-md">
                01:15
              </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">محمد أحمد السيد</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">مراجعة تقرير فحص جرثومة المعدة</span>
</div>
</div>
<span class="material-symbols-outlined text-primary text-[20px]">videocam</span>
</div>
<div class="flex items-center justify-between p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container transition-colors">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-surface-container flex items-center justify-center text-primary font-bold font-label-md text-label-md">
                02:00
              </div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">سليمان إبراهيم الشريف</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">استفسار حساسية غذائية ودوائية</span>
</div>
</div>
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">chat</span>
</div>
</div>
<a class="mt-space-xs w-full py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface text-center font-label-md text-label-md font-semibold transition-colors flex items-center justify-center gap-space-xs" href="/doctor/dashboard">
<span class="material-symbols-outlined text-[18px]">calendar_today</span>
<span>عرض جدول المواعيد والاستشارات بالكامل</span>
</a>
</div>
<!-- Medical Safety Compliance Card -->
<div class="bg-gradient-to-br from-surface-container-lowest to-surface-container-low rounded-2xl p-space-lg shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[24px]">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-bold">نظام التدقيق الرقمي المعتمد</span>
<p class="font-label-sm text-label-sm text-on-surface-variant leading-relaxed">
            جميع الوصفات الإلكترونية الصادرة عبر حسابكم مشفرة ومطابقة لمعايير الهيئة العامة للغذاء والدواء.
          </p>
</div>
</div>
</aside>
</div>
</div></div></main><footer class="w-full bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] py-space-lg"><div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center justify-between gap-space-md text-on-surface-variant font-label-md text-label-md"><div class="flex items-center gap-space-sm"><div class="w-6 h-6 rounded-lg bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[14px]">local_pharmacy</span></div><span>منصة دوائي - بوابة الأطباء المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant">الامتثال الطبي والحماية السريرية الرقمية</span></div></div></footer>
@endsection
