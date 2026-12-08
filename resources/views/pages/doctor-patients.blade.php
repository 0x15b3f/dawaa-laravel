@extends('layouts.dawaa')

@section('body_class', 'bg-surface text-on-surface font-body-md text-body-md min-h-screen antialiased selection:bg-primary-fixed selection:text-on-primary-fixed')
@push('head')
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "tertiary-container": "#5f5e5e", "surface-dim": "#dadadb", "surface": "#f9f9fa", "surface-variant": "#e2e2e3", "primary-container": "#b91c1c", "outline-variant": "#e4beb9", "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#474746", "inverse-on-surface": "#f0f1f2", "outline": "#8f6f6c", "on-tertiary-container": "#dbd8d7", "primary": "#93000b", "secondary-fixed-dim": "#ffb4ab", "on-secondary-container": "#fffbff", "tertiary-fixed-dim": "#c8c6c5", "primary-fixed": "#ffdad6", "on-error": "#ffffff", "surface-bright": "#f9f9fa", "secondary-container": "#de2e2c", "inverse-surface": "#2f3132", "on-primary-fixed-variant": "#93000b", "on-secondary-fixed-variant": "#93000d", "tertiary": "#474646", "on-surface": "#1a1c1d", "on-secondary-fixed": "#410002", "surface-container-high": "#e8e8e9", "on-surface-variant": "#5b403d", "on-error-container": "#93000a", "error": "#ba1a1a", "on-tertiary-fixed": "#1c1b1b", "on-primary": "#ffffff", "surface-container-lowest": "#ffffff", "secondary-fixed": "#ffdad6", "inverse-primary": "#ffb4ab", "background": "#f9f9fa", "on-primary-fixed": "#410002", "on-primary-container": "#ffcdc7", "error-container": "#ffdad6", "surface-container-highest": "#e2e2e3", "primary-fixed-dim": "#ffb4ab", "surface-container": "#eeeeef", "on-tertiary": "#ffffff", "tertiary-fixed": "#e5e2e1", "secondary": "#b90c17", "surface-container-low": "#f3f3f4", "on-background": "#1a1c1d", "surface-tint": "#b91c1c" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "gutter-mobile": "1rem", "space-md": "1rem", "space-xl": "2.5rem", "margin": "3rem", "margin-mobile": "1.25rem", "space-lg": "1.5rem", "gutter": "1.5rem", "space-xs": "0.25rem", "space-sm": "0.5rem" }, "fontFamily": { "label-sm": ["Cairo"], "headline-md": ["Cairo"], "headline-lg": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"], "headline-sm": ["Cairo"], "body-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "body-md": ["Cairo"], "label-md": ["Cairo"], "headline-lg-mobile": ["Cairo"] }, "fontSize": { "label-sm": ["11px", { "lineHeight": "16px", "fontWeight": "700" }], "headline-md": ["24px", { "lineHeight": "34px", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "42px", "fontWeight": "700" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "fontWeight": "800" }], "headline-sm": ["20px", { "lineHeight": "30px", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "30px", "fontWeight": "500" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "fontWeight": "800" }], "body-sm": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "body-md": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "fontWeight": "700" }] } } } };</script>
@endpush

@section('content')
<header class="fixed top-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-margin flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-xl"><a class="flex items-center gap-space-sm focus:outline-none" data-path="doctor-dashboard" href="/doctor/dashboard"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><span class="material-symbols-outlined text-on-primary text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">بوابة الطبيب المعتمد</span></div></a><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-surface-container text-primary font-bold rounded-lg"><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="doctor-dashboard" href="/doctor/dashboard">لوحة التحكم</a><a aria-current="page" class="px-space-md py-space-sm transition-colors bg-surface-container text-primary font-bold rounded-lg" data-path="patients-list" href="/doctor/patients">قائمة المرضى</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg" data-path="medical-records" href="/doctor/patients">الملفات الطبية</a><a class="px-space-md py-space-sm text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-lg transition-colors font-label-lg text-label-lg flex items-center gap-space-xs" data-path="notifications-prescriptions" href="/doctor/patients">الإشعارات والوصفات</a></nav></div><div class="flex items-center gap-space-md"><div class="relative"><button aria-label="التنبيهات السريرية" class="w-10 h-10 rounded-xl bg-surface-container-low hover:bg-surface-container hover:text-on-surface text-on-surface-variant flex items-center justify-center transition-colors relative" type="button"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-secondary"></span></button></div><div class="h-8 w-px bg-surface-container-high hidden sm:block"></div><div class="flex items-center gap-space-sm bg-surface-container-low px-space-sm py-space-xs rounded-xl"><div class="relative"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-surface-container-lowest"></span></div><div class="hidden md:flex flex-col"><div class="flex items-center gap-space-xs"><span class="font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-emerald-600 bg-emerald-50 px-1 rounded">متصل</span></div><span class="font-label-sm text-label-sm text-on-surface-variant">استشاري باطنة</span></div></div><a class="flex items-center gap-space-xs text-on-surface-variant hover:text-primary hover:bg-surface-container-low px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md" data-path="doctor-login" href="/doctor/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-surface min-h-[calc(100vh-80px)]"><div class="max-w-[1280px] mx-auto px-margin py-space-lg"><div class="flex flex-col w-full">
<!-- Subtle Ambient Glow -->
<div class="relative w-full">
<div class="absolute -top-12 right-1/4 w-96 h-96 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="absolute top-24 left-10 w-72 h-72 bg-secondary-fixed/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
<!-- Header Section -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-xl">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span>العيادة الاستشارية</span>
<span class="material-symbols-outlined text-[14px]">chevron_left</span>
<span class="text-primary font-bold">إدارة المرضى</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">سجل المرضى والمراجعين</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl leading-relaxed">
          إدارة ومتابعة السجلات الطبية للمرضى المراجعين في العيادة، ومراجعة الخطط العلاجية وتاريخ الوصفات الدوائية والتحذيرات السريرية.
        </p>
</div>
<!-- Action Group -->
<div class="flex items-center gap-space-sm flex-wrap self-start lg:self-center">
<button class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container transition-colors shadow-sm font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">download</span>
<span>تصدير السجل (.CSV)</span>
</button>
<button class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-xl bg-primary text-on-primary hover:bg-secondary transition-all shadow-[0_4px_16px_-2px_rgba(185,28,28,0.35)] font-label-lg text-label-lg" type="button">
<span class="material-symbols-outlined text-[20px]">person_add</span>
<span>إضافة مريض جديد إلى العيادة</span>
</button>
</div>
</div>
<!-- Quick Vital KPI Strip -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md mb-space-xl">
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">إجمالي المراجعين</span>
<span class="font-display-lg text-display-lg text-on-surface mt-space-xs">142</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">groups</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">متابعة دورية نشطة</span>
<span class="font-display-lg text-display-lg text-on-surface mt-space-xs">38</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-emerald-700">
<span class="material-symbols-outlined text-[26px]">sync</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">وصفات جارية الصرف</span>
<span class="font-display-lg text-display-lg text-on-surface mt-space-xs">24</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]">prescriptions</span>
</div>
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-error">حالات حرجة / مراجعة</span>
<span class="font-display-lg text-display-lg text-error mt-space-xs">5</span>
</div>
<div class="w-12 h-12 rounded-xl bg-error-container/40 flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[26px]">priority_high</span>
</div>
</div>
</div>
<!-- Search & Filter Controls -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm mb-space-lg flex flex-col gap-space-md">
<div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-space-md">
<!-- Search Input -->
<div class="relative flex-1">
<span class="absolute inset-y-0 right-3.5 flex items-center pointer-events-none text-on-surface-variant">
<span class="material-symbols-outlined text-[22px]">search</span>
</span>
<input class="w-full pr-11 pl-4 h-12 rounded-xl bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary/20 transition-all" placeholder="ابحث بالاسم، رقم الملف الطبي (مثل MED-88402)، أو رقم الهاتف..." type="text"/>
<button class="absolute inset-y-0 left-2 my-auto h-8 px-2.5 rounded-lg bg-surface-container text-on-surface-variant hover:text-on-surface text-label-sm font-label-sm flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">qr_code_scanner</span>
<span class="hidden sm:inline">مسح الباركود</span>
</button>
</div>
<!-- Sort Select -->
<div class="flex items-center gap-space-xs self-end md:self-auto shrink-0">
<span class="font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">الترتيب حسب:</span>
<div class="relative">
<select class="appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md h-12 pr-4 pl-9 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
<option selected="">الأحدث زيارة أولاً</option>
<option>الاسم أبجدياً (أ - ي)</option>
<option>رقم الملف الطبي</option>
<option>الأكثر نشاطاً واستخداماً</option>
</select>
<span class="absolute left-2.5 inset-y-0 flex items-center pointer-events-none text-on-surface-variant">
<span class="material-symbols-outlined text-[18px]">expand_more</span>
</span>
</div>
</div>
</div>
<!-- Quick Filter Pills -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-1 pt-0.5">
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm bg-primary text-on-primary font-bold shadow-sm whitespace-nowrap" type="button">
          الكل (142)
        </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors whitespace-nowrap" type="button">
          مرضى متابعة دورية (38)
        </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors whitespace-nowrap" type="button">
          وصفات نشطة (24)
        </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm bg-error-container/40 text-error hover:bg-error-container transition-colors whitespace-nowrap flex items-center gap-1 font-bold" type="button">
<span class="w-1.5 h-1.5 rounded-full bg-error"></span>
          حالات تتطلب مراجعة (5)
        </button>
<button class="px-space-md py-1.5 rounded-lg font-label-sm text-label-sm bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-on-surface transition-colors whitespace-nowrap flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">tune</span>
          تصفية متقدمة
        </button>
</div>
</div>
<!-- Patients Data Table & Cards Mosaic -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden mb-space-lg">
<div class="overflow-x-auto">
<table class="w-full text-right">
<thead class="bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
<tr>
<th class="py-space-md px-space-lg" scope="col">المريض ورقم الملف</th>
<th class="py-space-md px-space-md" scope="col">العمر وفصيلة الدم</th>
<th class="py-space-md px-space-md" scope="col">التنبيهات السريرية والحساسية</th>
<th class="py-space-md px-space-md" scope="col">آخر زيارة سريرية</th>
<th class="py-space-md px-space-md" scope="col">الخطة / الوصفة الحالية</th>
<th class="py-space-md px-space-lg text-left" scope="col">الإجراءات</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm">
<!-- Row 1: أحمد عبد الله عبد الرحمن -->
@forelse($patients as $row)
<tr class="border-t border-outline-variant/40">
<td class="py-space-md px-space-lg">
<div class="font-label-lg text-label-lg text-on-surface">{{ $row->name }}</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">ملف رقم {{ $row->id }}</div>
</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm">{{ $row->patientProfile?->blood_type ?? '—' }}</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-rose-700">{{ $row->patientProfile?->allergies ?? 'لا يوجد' }}</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm text-on-surface-variant">{{ $row->prescriptionsAsPatient()->latest()->value('created_at') ? dw_date($row->prescriptionsAsPatient()->latest()->value('created_at'), 'Y-m-d') : 'لا توجد زيارة' }}</td>
<td class="py-space-md px-space-md font-body-sm text-body-sm">{{ $row->prescriptionsAsPatient()->count() }} وصفة</td>
<td class="py-space-md px-space-lg text-left">
<a class="inline-flex items-center gap-1 px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg" href="{{ route('doctor.patients.record', $row) }}">الملف الطبي</a>
</td>
</tr>
@empty
<tr><td class="p-6 text-center font-body-md text-on-surface-variant" colspan="6">لا يوجد مرضى مطابقون.</td></tr>
@endforelse
>
</tbody>
</table>
</div>
<!-- Pagination & Table Metadata -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="font-label-sm text-label-sm text-on-surface-variant">
          عرض <span class="font-bold text-on-surface">1 إلى 5</span> من إجمالي <span class="font-bold text-on-surface">142</span> مريضاً مسجلاً
        </div>
<div class="flex items-center gap-space-xs">
<button class="w-9 h-9 rounded-lg bg-surface-container-low text-on-surface-variant/50 flex items-center justify-center cursor-not-allowed" disabled="" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_right</span>
</button>
<button class="w-9 h-9 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold flex items-center justify-center shadow-sm" type="button">
            1
          </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors" type="button">
            2
          </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors" type="button">
            3
          </button>
<span class="px-1 text-on-surface-variant">...</span>
<button class="w-9 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-md text-label-md flex items-center justify-center transition-colors" type="button">
            29
          </button>
<button class="w-9 h-9 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface flex items-center justify-center transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">chevron_left</span>
</button>
</div>
</div>
</div>
<!-- Clinical Insights & Fast Prescribe Drawer Banner -->
<div class="bg-gradient-to-l from-primary-fixed/40 via-surface-container-lowest to-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-md">
<span class="material-symbols-outlined text-[30px]">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface">فحص التفاعلات الدوائية والحساسيات التلقائي</span>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
            يقوم نظام «دوائي» السريري بمقارنة الحساسيات الموثقة مع قاعدة الأدوية المعتمدة لتحذير الطبيب فورياً قبل اعتماد أي وصفة طبية جديدة.
          </p>
</div>
</div>
<a class="shrink-0 px-space-md py-space-sm rounded-xl bg-surface-container text-primary hover:bg-primary hover:text-on-primary font-label-md text-label-md font-bold transition-all flex items-center gap-1.5" data-path="notifications-prescriptions" href="/doctor/dashboard">
<span class="material-symbols-outlined text-[18px]">bolt</span>
<span>مراجعة البروتوكولات السريرية</span>
</a>
</div>
</div>
</div></div></main><footer class="w-full bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] py-space-lg"><div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center justify-between gap-space-md text-on-surface-variant font-label-md text-label-md"><div class="flex items-center gap-space-sm"><div class="w-6 h-6 rounded-lg bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[14px]">local_pharmacy</span></div><span>منصة دوائي - بوابة الأطباء المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant">الامتثال الطبي والحماية السريرية الرقمية</span></div></div></footer>
@endsection
