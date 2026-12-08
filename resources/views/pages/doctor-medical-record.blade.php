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
            {{ mb_substr($patient->name, 0, 1) }}
          </div>
<span class="absolute -bottom-1 -left-1 w-5 h-5 rounded-full bg-emerald-500 border-2 border-surface-container-lowest flex items-center justify-center text-white text-[10px]">
<span class="material-symbols-outlined text-[12px]">check</span>
</span>
</div>
<div class="flex flex-col min-w-0">
<div class="flex flex-wrap items-center gap-space-xs">
<div class="flex flex-wrap items-center gap-space-xs">
<h1 class="font-headline-md text-headline-md text-on-surface font-bold">{{ $patient->name }}</h1>
<span class="px-space-sm py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-md text-label-md" dir="ltr">ملف: #MED-{{ str_pad((string) $patient->id, 5, '0', STR_PAD_LEFT) }}</span>
<span class="px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-md text-label-md font-semibold">{{ $patient->patientProfile?->blood_type ?: 'فصيلة غير محددة' }}</span>
</div>
<div class="flex flex-wrap items-center gap-x-space-md gap-y-1 text-on-surface-variant font-body-sm text-body-sm mt-1">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">cake</span>
{{ $patient->patientProfile?->birth_date ? (\Illuminate\Support\Carbon::parse($patient->patientProfile->birth_date)->age . ' سنة') : 'العمر غير مسجل' }} ({{ $patient->patientProfile?->gender === 'female' ? 'أنثى' : ($patient->patientProfile?->gender === 'male' ? 'ذكر' : 'غير محدد') }})
</span>
<span class="w-1 h-1 rounded-full bg-surface-container-highest"></span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-tertiary">phone</span>
<span dir="ltr">{{ $patient->phone }}</span>
</span>
</div>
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
@if($patient->patientProfile?->allergies && ! str_contains(mb_strtolower($patient->patientProfile->allergies), 'لا يوجد'))
<div class="w-full bg-error-container/40 rounded-xl p-space-md flex items-start gap-space-sm">
<div class="w-9 h-9 rounded-lg bg-error text-on-error flex items-center justify-center flex-shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">warning</span>
</div>
<div class="flex flex-col flex-grow">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-error-container font-bold">تنبيه طبي سريري: حساسية مسجلة</span>
<span class="px-2 py-0.5 rounded-full bg-error text-on-error font-label-sm text-label-sm">حرج للغاية</span>
</div>
<p class="font-body-sm text-body-sm text-on-error-container/90 mt-0.5">{{ $patient->patientProfile->allergies }}</p>
</div>
</div>
@endif
</section>
<!-- NAVIGATION TABS -->
<section class="w-full bg-surface-container-lowest rounded-2xl shadow-sm p-space-xs">
<div class="flex items-center gap-space-xs overflow-x-auto">
<button class="px-space-md py-space-sm rounded-xl bg-primary text-on-primary font-label-lg text-label-lg flex items-center gap-space-xs whitespace-nowrap shadow-sm" type="button">
<span class="material-symbols-outlined text-[18px]">stethoscope</span>
<span>التشخيصات والزيارات الطبية</span>
<span class="px-2 py-0.5 rounded-full bg-white/20 font-label-sm text-label-sm">{{ number_format($prescriptions->count()) }}</span>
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
@forelse($prescriptions as $prescription)
<div class="relative flex flex-col gap-space-xs p-space-md rounded-xl bg-surface-container-lowest transition-all hover:bg-surface-container-low/50">
<div class="flex flex-wrap items-center justify-between gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="px-2.5 py-0.5 rounded-full border font-label-sm text-label-sm font-bold {{ dw_status_class($prescription->status) }}">{{ dw_status_label($prescription->status) }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant" dir="ltr">{{ $prescription->code }}</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">calendar_today</span>
{{ dw_date($prescription->created_at, 'Y-m-d h:i A') }}
</span>
</div>
<div class="flex items-center justify-between mt-1">
<h3 class="font-body-lg text-body-lg text-on-surface font-bold">{{ $prescription->diagnosis ?: 'بدون تشخيص مسجل' }}</h3>
<span class="font-label-md text-label-md text-tertiary">{{ $prescription->doctor->name }}</span>
</div>
@if($prescription->notes)
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $prescription->notes }}</p>
@endif
<div class="bg-surface-container rounded-lg p-space-sm mt-1 flex flex-col gap-1">
<span class="font-label-md text-label-md text-primary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">healing</span>
                الخطة الدوائية:
              </span>
@foreach($prescription->items as $item)
<p class="font-body-sm text-body-sm text-on-surface">{{ $item->medicine_name }} — {{ $item->dose }} — {{ $item->duration }}@if($item->instructions) · {{ $item->instructions }}@endif</p>
@endforeach
</div>
</div>
@empty
<div class="p-space-md rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">لا توجد وصفات مسجلة لهذا المريض بعد.</div>
@endforelse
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
<form class="flex flex-col gap-space-md" method="POST" action="{{ route('doctor.prescriptions.store', $patient) }}">
@csrf
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant">المريض المستفيد</label>
<div class="h-12 px-space-md rounded-xl bg-surface-container-low flex items-center justify-between text-on-surface font-label-lg text-label-lg">
<span class="font-semibold">{{ $patient->name }} <span dir="ltr">(#MED-{{ str_pad((string) $patient->id, 5, '0', STR_PAD_LEFT) }})</span></span>
<span class="material-symbols-outlined text-emerald-600 text-[18px]">verified_user</span>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="diagnosis">التشخيص السريري</label>
<div class="relative">
<input class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary" id="diagnosis" list="diagnosis-list" name="diagnosis" required type="text" value="{{ old('diagnosis') }}"/>
<datalist id="diagnosis-list">
@foreach($diagnoses as $diagnosis)
<option value="{{ $diagnosis }}"></option>
@endforeach
</datalist>
</div>
</div>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between">
<label class="font-label-md text-label-md text-on-surface-variant" for="medicine_name">الدواء الموصوف</label>
<span class="font-label-sm text-label-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">shield</span>
                فحص فوري ضد الحساسية
              </span>
</div>
<div class="relative">
<input class="w-full h-12 pr-11 pl-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="medicine_name" list="medicine-list" name="medicine_name" placeholder="ابحث باسم الدواء التجاري أو المادة الفعالة" required type="text" value="{{ old('medicine_name') }}"/>
<span class="material-symbols-outlined absolute right-3 top-3 text-tertiary text-[22px]">search</span>
</div>
<datalist id="medicine-list">
@foreach($medicines as $medicine)
<option value="{{ $medicine->displayName() }}"></option>
@endforeach
</datalist>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="medicine_id">ربط بدليل الأدوية (اختياري)</label>
<div class="relative">
<select class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary appearance-none cursor-pointer" id="medicine_id" name="medicine_id">
<option value="">بدون ربط</option>
@foreach($medicines as $medicine)
<option value="{{ $medicine->id }}" @selected((string) old('medicine_id') === (string) $medicine->id)>{{ $medicine->displayName() }}</option>
@endforeach
</select>
<span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="dose">الجرعة والتكرار</label>
<input class="h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="dose" name="dose" required type="text" value="{{ old('dose') }}"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="duration">مدة الاستخدام</label>
<div class="relative">
<select class="w-full h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary appearance-none cursor-pointer" id="duration" name="duration" required>
@foreach($durations as $duration)
<option value="{{ $duration }}" @selected(old('duration') === $duration)>{{ $duration }}</option>
@endforeach
</select>
<span class="material-symbols-outlined absolute left-3 top-3 text-on-surface-variant pointer-events-none text-[20px]">expand_more</span>
</div>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="instructions">تعليمات الطبيب للمريض والصيدلي</label>
<textarea class="w-full p-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="instructions" name="instructions" placeholder="اكتب تعليمات الاستخدام الخاصة، التوقيت مع الأكل، ومتى يجب إيقاف الدواء." rows="3">{{ old('instructions') }}</textarea>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-md text-label-md text-on-surface-variant" for="notes">ملاحظات داخلية (اختياري)</label>
<input class="h-12 px-space-md rounded-xl bg-surface-container text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary" id="notes" name="notes" type="text" value="{{ old('notes') }}"/>
</div>
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">verified</span>
<span>الحساسية المسجلة للمريض: {{ $patient->patientProfile?->allergies ?: 'لا يوجد' }}</span>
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
<!-- ASSOCIATED PHARMACY ORDERS -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">local_shipping</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">طلبات الصرف من الصيدليات</h2>
</div>
<span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm font-bold">
            {{ number_format($orders->count()) }} طلب
          </span>
</div>
<div class="flex flex-col gap-space-sm">
@forelse($orders as $order)
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs hover:bg-surface-container transition-colors">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg text-primary font-bold" dir="ltr">#{{ $order->code }}</span>
<span class="px-2.5 py-0.5 rounded-full border font-label-sm text-label-sm font-semibold {{ dw_status_class($order->status) }}">{{ dw_status_label($order->status) }}</span>
</div>
<div class="flex items-center justify-between text-on-surface font-label-md text-label-md">
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]">storefront</span>
                {{ $order->pharmacy->name }}
              </span>
<span class="text-tertiary">{{ dw_date($order->created_at, 'Y-m-d') }}</span>
</div>
<div class="text-on-surface font-body-sm text-body-sm bg-surface-container-lowest p-2 rounded-lg mt-1">
              {{ $order->items->pluck('medicine_name')->join(' + ') }}
            </div>
<div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant mt-0.5">
<span>الإجمالي: <strong class="text-on-surface">{{ dw_money($order->total) }}</strong></span>
<span>{{ $order->fulfillment === 'delivery' ? 'توصيل منزلي' : 'استلام شخصي' }}</span>
</div>
</div>
@empty
<div class="p-space-md rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">لا توجد طلبات صرف مسجلة لهذا المريض.</div>
@endforelse
</div>
</section>
<!-- PATIENT VITALS & COMPLIANCE SUMMARY -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">monitor_heart</span>
<span>ملخص سريري سريع</span>
</h3>
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">عدد الوصفات</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">{{ number_format($prescriptions->count()) }}</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">آخر زيارة</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">{{ $prescriptions->first() ? dw_date($prescriptions->first()->created_at, 'Y-m-d') : '—' }}</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">فصيلة الدم</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">{{ $patient->patientProfile?->blood_type ?: 'غير محدد' }}</span>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">طلبات الصرف</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold mt-1">{{ number_format($orders->count()) }}</span>
</div>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<span class="text-on-surface-variant font-label-sm">تاريخ التسجيل في المنصة</span>
<span class="font-body-sm text-on-surface">{{ dw_date($patient->created_at, 'Y-m-d') }}</span>
</div>
</section>
<!-- CLINICAL NOTES & FAST SHARING -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg flex flex-col gap-space-sm">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">assignment</span>
<span>الحساسيات والأمراض المزمنة المسجلة</span>
</h3>
<div class="p-space-sm rounded-xl bg-surface-container-low">
<span class="font-label-md text-label-md text-on-surface-variant">الحساسيات:</span>
<p class="font-body-sm text-body-sm text-on-surface m-0">{{ $patient->patientProfile?->allergies ?: 'لا توجد حساسية مسجلة.' }}</p>
</div>
<div class="p-space-sm rounded-xl bg-surface-container-low">
<span class="font-label-md text-label-md text-on-surface-variant">الأمراض المزمنة:</span>
<p class="font-body-sm text-body-sm text-on-surface m-0">{{ $patient->patientProfile?->chronic_conditions ?: 'لا توجد أمراض مزمنة مسجلة.' }}</p>
</div>
</section>
</div>
</div>
</div></div></main><footer class="w-full bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] py-space-lg"><div class="max-w-[1280px] mx-auto px-margin flex flex-col sm:flex-row items-center justify-between gap-space-md text-on-surface-variant font-label-md text-label-md"><div class="flex items-center gap-space-sm"><div class="w-6 h-6 rounded-lg bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[14px]">local_pharmacy</span></div><span>منصة دوائي - بوابة الأطباء المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md"><span class="font-label-sm text-label-sm text-on-surface-variant">الامتثال الطبي والحماية السريرية الرقمية</span></div></div></footer>
@endsection
