@extends('layouts.dawaa')

@section('body_class', 'bg-surface text-on-surface font-body-md text-body-md min-h-screen antialiased selection:bg-primary-fixed selection:text-on-primary-fixed')
@push('head')
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "tertiary-container": "#5f5e5e", "surface-dim": "#dadadb", "surface": "#f9f9fa", "surface-variant": "#e2e2e3", "primary-container": "#b91c1c", "outline-variant": "#e4beb9", "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#474746", "inverse-on-surface": "#f0f1f2", "outline": "#8f6f6c", "on-tertiary-container": "#dbd8d7", "primary": "#93000b", "secondary-fixed-dim": "#ffb4ab", "on-secondary-container": "#fffbff", "tertiary-fixed-dim": "#c8c6c5", "primary-fixed": "#ffdad6", "on-error": "#ffffff", "surface-bright": "#f9f9fa", "secondary-container": "#de2e2c", "inverse-surface": "#2f3132", "on-primary-fixed-variant": "#93000b", "on-secondary-fixed-variant": "#93000d", "tertiary": "#474646", "on-surface": "#1a1c1d", "on-secondary-fixed": "#410002", "surface-container-high": "#e8e8e9", "on-surface-variant": "#5b403d", "on-error-container": "#93000a", "error": "#ba1a1a", "on-tertiary-fixed": "#1c1b1b", "on-primary": "#ffffff", "surface-container-lowest": "#ffffff", "secondary-fixed": "#ffdad6", "inverse-primary": "#ffb4ab", "background": "#f9f9fa", "on-primary-fixed": "#410002", "on-primary-container": "#ffcdc7", "error-container": "#ffdad6", "surface-container-highest": "#e2e2e3", "primary-fixed-dim": "#ffb4ab", "surface-container": "#eeeeef", "on-tertiary": "#ffffff", "tertiary-fixed": "#e5e2e1", "secondary": "#b90c17", "surface-container-low": "#f3f3f4", "on-background": "#1a1c1d", "surface-tint": "#b91c1c" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "gutter-mobile": "1rem", "space-md": "1rem", "space-xl": "2.5rem", "margin": "3rem", "margin-mobile": "1.25rem", "space-lg": "1.5rem", "gutter": "1.5rem", "space-xs": "0.25rem", "space-sm": "0.5rem" }, "fontFamily": { "label-sm": ["Cairo"], "headline-md": ["Cairo"], "headline-lg": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"], "headline-sm": ["Cairo"], "body-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "body-md": ["Cairo"], "label-md": ["Cairo"], "headline-lg-mobile": ["Cairo"] }, "fontSize": { "label-sm": ["11px", { "lineHeight": "16px", "fontWeight": "700" }], "headline-md": ["24px", { "lineHeight": "34px", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "42px", "fontWeight": "700" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "fontWeight": "800" }], "headline-sm": ["20px", { "lineHeight": "30px", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "30px", "fontWeight": "500" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "fontWeight": "800" }], "body-sm": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "body-md": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "fontWeight": "700" }] } } } };</script>
@endpush

@section('content')
<header class="fixed top-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-margin flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-xl"><a class="flex items-center gap-space-sm focus:outline-none" data-path="doctor-dashboard" href="/doctor/dashboard"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><span class="material-symbols-outlined text-on-primary text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">بوابة الطبيب المعتمد</span></div></a><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-surface-container text-primary font-bold rounded-lg"><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="doctor-dashboard" href="/doctor/dashboard">لوحة التحكم</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="patients-list" href="/doctor/patients">قائمة المرضى</a><a aria-current="page" class="px-space-md py-space-sm transition-colors bg-surface-container text-primary font-bold rounded-lg" data-path="medical-records" href="/doctor/patients">الملفات الطبية</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg flex items-center gap-space-xs" data-path="notifications-prescriptions" href="/doctor/patients">الإشعارات والوصفات</a></nav></div><div class="flex items-center gap-space-md"><div class="relative"><button aria-label="التنبيهات السريرية" class="w-10 h-10 rounded-xl bg-surface-container-low hover:bg-surface-container hover:text-on-surface text-on-surface-variant flex items-center justify-center transition-colors relative" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-secondary"></span></button></div><div class="h-8 w-px bg-surface-container-high hidden sm:block"></div><div class="flex items-center gap-space-sm bg-surface-container-low px-space-sm py-space-xs rounded-xl"><div class="relative"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-surface-container-lowest"></span></div><div class="hidden md:flex flex-col"><div class="flex items-center gap-space-xs"><span class="font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-emerald-600 bg-emerald-50 px-1 rounded">متصل</span></div><span class="font-label-sm text-label-sm text-on-surface-variant">استشاري باطنة</span></div></div><a class="flex items-center gap-space-xs text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md" data-path="doctor-login" href="/doctor/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]"><div class="max-w-[1280px] mx-auto px-margin py-space-lg"><div class="flex flex-col w-full gap-space-lg">
<!-- PATIENT HEADER CARD & EMERGENCY ALERT -->
<section class="w-full bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md">
<!-- Top Row: Patient Info & Fast Doctor Actions -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md pb-space-xs">
<div class="flex items-start sm:items-center gap-space-md">
<div class="relative flex-shrink-0">
<div class="w-16 h-16 rounded-2xl bg-surface-container flex items-center justify-center text-primary font-headline-md text-headline-md font-bold">
            أس
          </div>
<span class="absolute -bottom-1 -left-1 w-5 h-5 rounded-full bg-emerald-500 border-2 border-surface-container-lowest flex items-center justify-center text-white text-[10px]">
<span class="material-symbols-outlined text-[12px]">check</span>
</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex flex-wrap items-center gap-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface font-bold">أحمد عبد الله عبد الرحمن</h1>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md">
              ملف: #MED-88402
            </span>
<span class="px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-md text-label-md font-semibold">
              O+ فصيلة الدم
            </span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">cake</span>
              36 سنة (ذكر)
            </span>
<span class="w-1 h-1 rounded-full bg-surface-container-highest"></span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">badge</span>
              هوية وطنية: 1098****32
            </span>
<span class="w-1 h-1 rounded-full bg-surface-container-highest"></span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">phone</span>
              01012345678
            </span>
</div>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-wrap items-center gap-space-xs sm:gap-space-sm">
<button class="px-space-md py-space-sm rounded-xl bg-primary text-on-primary hover:bg-secondary transition-colors font-label-lg text-label-lg flex items-center gap-space-xs shadow-sm" onclick="document.getElementById('new-rx-form').scrollIntoView({ behavior: 'smooth' })" type="button">
<span class="material-symbols-outlined text-[18px]">prescriptions</span>
<span>إصدار وصفة / خطة</span>
</button>
<button class="px-space-md py-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors font-label-lg text-label-lg flex items-center gap-space-xs" onclick="document.getElementById('diagnosis-section').scrollIntoView({ behavior: 'smooth' })" type="button">
<span class="material-symbols-outlined text-[18px]">add_chart</span>
<span>تشخيص جديد</span>
</button>
<button class="p-space-sm rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors" onclick="window.print()" title="طباعة التقرير الطبي" type="button">
<span class="material-symbols-outlined text-[20px]">print</span>
</button>
</div>
</div>
<!-- CRITICAL CLINICAL ALLERGY BANNER -->
<div class="w-full bg-error-container/40 rounded-xl p-space-md flex items-start gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-error text-on-error flex items-center justify-center flex-shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex flex-col flex-grow">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-error-container font-bold">تنبيه طبي سريري عاجل: حساسية مؤكدة تجاه البنسلين (Penicillin Allergy)</span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm">حرج للغاية</span>
</div>
<p class="font-body-sm text-body-sm text-on-error-container/90 mt-0.5">
          يمنع منعاً باتاً وصف أو صرف أي من مشتقات البيتا لاكتام (أموكسيسيلين، أوجمنتين، سيفالوسبورين) دون إجراء فحص البدائل الآمنة المعتمدة. نظام الفحص الآلي مفعّل بالكامل.
        </p>
</div>
</div>
</section>
<!-- NAVIGATION TABS -->
<section class="w-full bg-surface-container-lowest rounded-2xl shadow-sm p-space-xs">
<div class="flex items-center gap-space-xs overflow-x-auto">
<button class="px-space-md py-space-sm rounded-xl bg-primary text-on-primary font-label-lg text-label-lg flex items-center gap-space-xs whitespace-nowrap shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">stethoscope</span>
<span>التشخيصات والزيارات الطبية</span>
<span class="px-2 py-0.5 rounded-full bg-white/20 font-label-sm text-label-sm">4</span>
</button>
<button class="px-space-md py-space-sm rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors font-label-lg text-label-lg flex items-center gap-space-xs whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">medication</span>
<span>الخطط العلاجية والوصفات</span>
</button>
<button class="px-space-md py-space-sm rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors font-label-lg text-label-lg flex items-center gap-space-xs whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">labs</span>
<span>الفحوصات والملاحظات السريرية</span>
</button>
<button class="px-space-md py-space-sm rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-colors font-label-lg text-label-lg flex items-center gap-space-xs whitespace-nowrap" type="button">
<span class="material-symbols-outlined text-[18px]">medical_information</span>
<span>سجل الحساسيات والمزمنة</span>
</button>
</div>
</section>
<!-- MAIN MEDICAL CONTENT GRID: 8 COLUMNS CLINICAL / 4 COLUMNS PRESCRIPTION & ORDERS -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- LEFT/CENTER COLUMN (8 COLS): DIAGNOSES TIMELINE & NEW TREATMENT PLAN FORM -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- DIAGNOSES TIMELINE SECTION -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md" id="diagnosis-section">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">history_edu</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">سجل التشخيصات والزيارات الطبية</h2>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">مرتّبة من الأحدث إلى الأقدم</span>
</div>
<!-- Timeline Items Container -->
<div class="flex flex-col gap-space-md relative mt-space-xs">
<!-- Recent Diagnosis (Active) -->
<div class="relative flex flex-col gap-space-xs p-space-md rounded-xl bg-surface-container-low/70 transition-all hover:shadow-md">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-sm text-label-sm font-bold">
                  تشخيص معتمد نشط
                </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">العيادة الباطنية الأولى</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">calendar_today</span>
                24 مايو 2024
              </span>
</div>
<div class="flex items-center justify-between mt-1">
<h3 class="font-body-lg text-body-lg text-on-surface font-bold">التهاب حاد في الجيوب الأنفية والمسالك التنفسية العلوية (Acute Sinusitis)</h3>
<span class="font-label-md text-label-md text-primary font-medium">{{ auth()->user()->name }}</span>
</div>
<div class="bg-surface-container-lowest rounded-lg p-space-sm mt-1 text-on-surface font-body-sm text-body-sm">
<div class="font-label-md text-label-md text-on-surface-variant mb-1">الملاحظات والأعراض السريرية:</div>
              ارتفاع طفيف بالحرارة (38.1°م)، صداع جبهي، احتقان أنفي متواصل، الحلق محتقن بصورة معتدلة دون علامات لعدوى ثانوية في الصدر. الرئتان نظيفتان بالفحص السماعي.
            </div>
<div class="bg-surface-container rounded-lg p-space-sm mt-1 flex flex-col gap-1">
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">healing</span>
                الخطة الدوائية المقترحة:
              </span>
<p class="font-body-sm text-body-sm text-on-surface">
                علاج داعم بمضادات الهيستامين (كلاريتين)، وبنادول إكسترا عند اللزوم لتسكين الصداع والحرارة، مع بخاخ ملحي للأنف وتفادي أي مضاد ينتمي للبنسلين.
              </p>
</div>
</div>
<!-- Past Diagnosis -->
<div class="relative flex flex-col gap-space-xs p-space-md rounded-xl bg-surface-container-lowest transition-all hover:bg-surface-container-low/50">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-semibold">
                  مكتمل / مستقر
                </span>
<span class="font-body-sm text-body-sm text-on-surface-variant">عيادة الجهاز الهضمي</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">calendar_today</span>
                10 يناير 2024
              </span>
</div>
<div class="flex items-center justify-between mt-1">
<h3 class="font-body-lg text-body-lg text-on-surface font-semibold">التهاب المعدة وارتجاع المريء الخفيف (GERD / Mild Gastritis)</h3>
<span class="font-label-md text-label-md text-tertiary">د. محمود الشريف</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
              أعراض حرقة فم المعدة مع حموضة ليلية. تم فحص جرثومة المعدة H. Pylori وكانت النتيجة سلبية.
            </p>
<div class="flex items-center gap-space-xs mt-1 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
<span>تم وصف أوميبرازول 20 ملغ لمدة أسبوعين مع تحسن سريري ملحوظ.</span>
</div>
</div>
</div>
</section>
<!-- INTEGRATED PRESCRIPTION & TREATMENT PLAN BUILDER FORM -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md" id="new-rx-form">
<div class="flex items-center justify-between pb-space-xs">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">edit_note</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">نموذج إصدار خطة علاجية ووصفة طبية جديدة</h2>
<p class="font-label-sm text-label-sm text-on-surface-variant">مربوطة آلياً بمنظومة صيدليات دوائي المعتمدة والفحص السريري للتفاعلات</p>
</div>
</div>
<span class="hidden sm:inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-label-sm text-label-sm font-semibold">
            نظام التحقق الذكي: نشط
          </span>
</div>
<form class="flex flex-col gap-space-md" onsubmit="event.preventDefault(); alert('تم اعتماد الخطة العلاجية والوصفة الطبية بنجاح وإرسالها لصيدليات دوائي المعتمدة للمريض أحمد عبد الله عبد الرحمن.');">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- Patient Auto-selected -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">المريض المستفيد</label>
<div class="h-12 px-space-md rounded-xl bg-surface-container-low flex items-center justify-between text-on-surface font-label-lg text-label-lg">
<span class="font-semibold">أحمد عبد الله عبد الرحمن (#MED-88402)</span>
<span class="material-symbols-outlined text-emerald-600 text-[18px]">verified_user</span>
</div>
</div>
<!-- Linked Diagnosis -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">التشخيص السريري المرتبط</label>
<div class="relative">
<select class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary appearance-none cursor-pointer">
<option selected="">التهاب حاد في الجيوب الأنفية والمسالك التنفسية (24 مايو 2024)</option>
<option>متابعة روتينية / استشارة دورية عامة</option>
<option>ارتجاع المريء الخفيف (10 يناير 2024)</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
</div>
<!-- Medication Search Input with Smart Allergy Block Trigger -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md text-on-surface-variant">إضافة دواء من قاعدة أدوية دوائي</label>
<span class="font-label-sm text-label-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">shield</span>
                فحص فوري ضد الحساسية
              </span>
</div>
<div class="relative">
<input class="w-full h-12 pr-11 pl-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="med-search" placeholder="ابحث باسم الدواء التجاري أو العلمي..." type="text" value="بنادول إكسترا (Panadol Extra 500mg/65mg)"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-tertiary text-[22px]">search</span>
</div>
<!-- Quick Chips for common safe meds -->
<div class="flex flex-wrap items-center gap-space-xs mt-1">
<span class="font-label-sm text-label-sm text-on-surface-variant">مقترحات آمنة:</span>
<button class="px-2 py-0.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm transition-colors" onclick="document.getElementById('med-search').value='كلاريتين 10 ملغ (Loratadine)'" type="button">كلاريتين 10 ملغ</button>
<button class="px-2 py-0.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm transition-colors" onclick="document.getElementById('med-search').value='أوميبرازول 20 ملغ (Omeprazole)'" type="button">أوميبرازول 20 ملغ</button>
<button class="px-2 py-0.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-sm text-label-sm transition-colors" onclick="document.getElementById('med-search').value='فيتامين د3 50,000 وحدة دولية'" type="button">فيتامين د3</button>
<button class="px-2 py-0.5 rounded-lg bg-error-container text-error font-label-sm text-label-sm line-through hover:opacity-80" onclick="alert('تنبيه الأمان السريري: تم حظر Amoxicillin آلياً نظراً لحساسية البنسلين الموثقة للمريض.')" type="button">أموكسيسيلين (محظور)</button>
</div>
</div>
<!-- Dosage, Frequency, and Duration -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">الجرعة والتكرار</label>
<input class="h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" type="text" value="قرص واحد مرتين إلى 3 مرات يومياً عند الحاجة"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">مدة الاستخدام</label>
<div class="relative">
<select class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary appearance-none cursor-pointer">
<option selected="">5 أيام (أو حتى زوال الأعراض)</option>
<option>7 أيام</option>
<option>14 يوماً</option>
<option>30 يوماً (علاج شهري)</option>
</select>
<span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
</div>
<!-- Instructions for Patient & Pharmacist -->
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">تعليمات الطبيب للمريض والصيدلي</label>
<textarea class="w-full p-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" placeholder="اكتب تعليمات الاستخدام الخاصة، التوقيت مع الطعام، أو إرشادات الاستلام..." rows="3">يؤخذ بعد الطعام مباشرة مع كوب ماء كامل. لا تتجاوز 6 أقراص خلال 24 ساعة. إذا استمرت آلام الجيوب الأنفية أكثر من 5 أيام يرجى مراجعة العيادة لإعادة التقييم.</textarea>
</div>
<!-- Submission Actions -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
<span>الرمز الإلكتروني للوصفة يولد تلقائياً ويحمى بالبصمة الرقمية للترخيص الطبي.</span>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<button class="w-full sm:w-auto px-space-xl py-space-sm rounded-xl bg-primary text-on-primary hover:bg-secondary transition-colors font-label-lg text-label-lg flex items-center justify-center gap-space-xs shadow-md" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>اعتماد وإرسال الخطة العلاجية للصيدلية</span>
</button>
</div>
</div>
</form>
</section>
</div>
<!-- RIGHT COLUMN (4 COLS): LINKED PRESCRIPTIONS, DISPENSING ORDERS & CLINICAL STATS -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- ASSOCIATED PHARMACY ORDERS (#ORD-9304, #ORD-9281) -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">local_shipping</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">الطلبات والوصفات المصروفة</h2>
</div>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">
            2 طلب
          </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          سجل الصرف الفعلي للمريض من خلال شبكة صيدليات منصة «دوائي» المعتمدة:
        </p>
<div class="flex flex-col gap-space-sm">
<!-- Order #ORD-9304 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs hover:bg-surface-container transition-colors">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-primary font-bold">طلب رقم: #ORD-9304</span>
<span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-label-sm text-label-sm font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                تم الاستلام
              </span>
</div>
<div class="flex items-center justify-between text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">storefront</span>
                صيدلية صيدلية الشفاء (فرع المنصورة)
              </span>
<span class="text-tertiary">24 مايو 2024</span>
</div>
<div class="text-on-surface font-body-sm text-body-sm bg-surface-container-lowest p-2 rounded-lg mt-1">
              بنادول إكسترا (Panadol Extra) + بخاخ أنف ملحي سينومارين.
            </div>
<div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mt-0.5">
<span>كود التوثيق الطبي: <strong class="text-on-surface">RX-8402-A</strong></span>
<span class="text-emerald-700 font-medium">مستلم شخصياً</span>
</div>
</div>
<!-- Order #ORD-9281 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs hover:bg-surface-container transition-colors">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-on-surface font-bold">طلب رقم: #ORD-9281</span>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold flex items-center gap-1">
<span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                مكتمل ومغلق
              </span>
</div>
<div class="flex items-center justify-between text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">storefront</span>
                صيدلية الدواء المتميزة
              </span>
<span class="text-tertiary">11 يناير 2024</span>
</div>
<div class="text-on-surface font-body-sm text-body-sm bg-surface-container-lowest p-2 rounded-lg mt-1">
              كبسولات أوميبرازول 20 ملغ (28 كبسولة).
            </div>
<div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mt-0.5">
<span>كود التوثيق الطبي: <strong class="text-on-surface">RX-7719-D</strong></span>
<span class="text-on-surface-variant">توصيل منزلي</span>
</div>
</div>
</div>
</section>
<!-- PATIENT VITALS & COMPLIANCE SUMMARY -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">monitor_heart</span>
<span>المؤشرات الحيوية والالتزام</span>
</h3>
<!-- Vitals Metric Cards -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">ضغط الدم</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">118/76</span>
<span class="font-label-sm text-label-sm text-emerald-600">مثالي وطبيعي</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">معدل النبض</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">72 <span class="font-label-sm text-label-sm font-normal">ن/د</span></span>
<span class="font-label-sm text-label-sm text-emerald-600">منتظم</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">كتلة الجسم (BMI)</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">24.2</span>
<span class="font-label-sm text-label-sm text-emerald-600">ضمن المعدل الصحي</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الالتزام بالجرعات</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold mt-1">94%</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">عبر تطبيق دوائي</span>
</div>
</div>
<!-- Adherence Sparkline/Progress visualization -->
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between text-label-sm font-label-sm">
<span class="text-on-surface-variant">معدل تناول العلاج بانتظام (آخر 30 يوم)</span>
<span class="text-emerald-700 font-bold">ممتاز</span>
</div>
<!-- Inline Minimal SVG Bar Chart -->
<svg class="w-full h-9 overflow-visible text-primary" viewbox="0 0 240 36">
<rect class="fill-surface-container-highest" height="28" rx="3" width="16" x="0" y="8"></rect>
<rect fill="currentColor" height="32" opacity="0.85" rx="3" width="16" x="24" y="4"></rect>
<rect fill="currentColor" height="26" opacity="0.85" rx="3" width="16" x="48" y="10"></rect>
<rect fill="currentColor" height="34" rx="3" width="16" x="72" y="2"></rect>
<rect fill="currentColor" height="30" opacity="0.85" rx="3" width="16" x="96" y="6"></rect>
<rect fill="currentColor" height="32" rx="3" width="16" x="120" y="4"></rect>
<rect fill="currentColor" height="28" opacity="0.75" rx="3" width="16" x="144" y="8"></rect>
<rect fill="currentColor" height="34" rx="3" width="16" x="168" y="2"></rect>
<rect fill="currentColor" height="32" rx="3" width="16" x="192" y="4"></rect>
<rect fill="currentColor" height="34" rx="3" width="16" x="216" y="2"></rect>
</svg>
<div class="flex justify-between text-[11px] text-tertiary">
<span>قبل 4 أسابيع</span>
<span>الأسبوع الحالي</span>
</div>
</div>
</section>
<!-- CLINICAL NOTES & FAST SHARING -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">assignment</span>
<span>الملاحظات الإكلينيكية الخاصة</span>
</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
          المريض متجاوب وملتزم بالتوجيهات الطبية، ينصح دائماً بالتأكيد عليه بقراءة ملصق المكونات الصيدلانية لتفادي أي احتواء غير مقصود للبنسلين أو أمبيسيلين.
        </p>
<div class="pt-space-xs flex items-center gap-space-xs">
<button class="w-full py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md flex items-center justify-center gap-1 transition-colors" type="button">
<span class="material-symbols-outlined text-[16px]">share</span>
<span>مشاركة السجل مع طبيب استشاري</span>
</button>
</div>
</section>
</div>
</div>
</div></div></main><footer class="w-full bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] py-space-lg"><div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center justify-between gap-space-md text-on-surface-variant font-label-md text-label-md"><div class="flex items-center gap-space-sm"><div class="w-6 h-6 rounded-lg bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[14px]">local_pharmacy</span></div><span>منصة دوائي - بوابة الأطباء المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant">الامتثال الطبي والحماية السريرية الرقمية</span></div></div></footer>
@endsection
