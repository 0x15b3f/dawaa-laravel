@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased')
@push('head')
<script id="tailwind-config">tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "surface-container-lowest": "#ffffff",
        "on-primary-container": "#ffcdc7",
        "background": "#f9f9fa",
        "on-background": "#1a1c1d",
        "secondary-container": "#de2e2c",
        "error": "#ba1a1a",
        "error-container": "#ffdad6",
        "primary-fixed-dim": "#ffb4ab",
        "surface": "#f9f9fa",
        "inverse-surface": "#2f3132",
        "outline-variant": "#e4beb9",
        "surface-container-highest": "#e2e2e3",
        "on-surface-variant": "#5b403d",
        "on-tertiary": "#ffffff",
        "on-surface": "#1a1c1d",
        "secondary-fixed": "#ffdad6",
        "secondary": "#b90c17",
        "primary-container": "#b91c1c",
        "tertiary": "#474646",
        "surface-variant": "#e2e2e3",
        "on-tertiary-fixed-variant": "#474746",
        "on-tertiary-container": "#dbd8d7",
        "on-secondary": "#ffffff",
        "tertiary-fixed": "#e5e2e1",
        "surface-container-low": "#f3f3f4",
        "tertiary-container": "#5f5e5e",
        "surface-tint": "#b91c1c",
        "outline": "#8f6f6c",
        "surface-container-high": "#e8e8e9",
        "on-primary": "#ffffff",
        "secondary-fixed-dim": "#ffb4ab",
        "on-error-container": "#93000a",
        "on-primary-fixed-variant": "#93000b",
        "on-tertiary-fixed": "#1c1b1b",
        "on-primary-fixed": "#410002",
        "surface-bright": "#f9f9fa",
        "tertiary-fixed-dim": "#c8c6c5",
        "surface-dim": "#dadadb",
        "primary": "#93000b",
        "inverse-on-surface": "#f0f1f2",
        "inverse-primary": "#ffb4ab",
        "primary-fixed": "#ffdad6",
        "surface-container": "#eeeeef",
        "on-secondary-container": "#fffbff",
        "on-secondary-fixed": "#410002",
        "on-secondary-fixed-variant": "#93000d",
        "on-error": "#ffffff"
      },
      "borderRadius": {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      "spacing": {
        "margin": "3rem",
        "space-md": "1rem",
        "space-xs": "0.25rem",
        "gutter-mobile": "1rem",
        "space-sm": "0.5rem",
        "space-xl": "2.5rem",
        "space-lg": "1.5rem",
        "margin-mobile": "1.25rem",
        "gutter": "1.5rem"
      },
      "fontFamily": {
        "headline-lg-mobile": ["Cairo"],
        "headline-md": ["Cairo"],
        "body-lg": ["Cairo"],
        "headline-sm": ["Cairo"],
        "display-lg-mobile": ["Cairo"],
        "body-md": ["Cairo"],
        "label-md": ["Cairo"],
        "label-sm": ["Cairo"],
        "label-lg": ["Cairo"],
        "body-sm": ["Cairo"],
        "headline-lg": ["Cairo"],
        "display-lg": ["Cairo"]
      },
      "fontSize": {
        "headline-lg-mobile": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "headline-md": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "body-lg": ["18px", {"lineHeight": "30px", "fontWeight": "500"}],
        "headline-sm": ["20px", {"lineHeight": "30px", "fontWeight": "600"}],
        "display-lg-mobile": ["30px", {"lineHeight": "40px", "fontWeight": "800"}],
        "body-md": ["16px", {"lineHeight": "26px", "fontWeight": "400"}],
        "label-md": ["12px", {"lineHeight": "18px", "fontWeight": "600"}],
        "label-sm": ["11px", {"lineHeight": "16px", "fontWeight": "700"}],
        "label-lg": ["14px", {"lineHeight": "20px", "fontWeight": "600"}],
        "body-sm": ["14px", {"lineHeight": "22px", "fontWeight": "400"}],
        "headline-lg": ["32px", {"lineHeight": "42px", "fontWeight": "700"}],
        "display-lg": ["40px", {"lineHeight": "52px", "fontWeight": "800"}]
      }
    }
  }
}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">المريض</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<!-- Breadcrumb Bar -->
<div class="w-full bg-surface-container-low/60 backdrop-blur-md">
<div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-sm flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="/patient/home">
<span class="material-symbols-outlined text-[16px]">home</span>
        الرئيسية
      </a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_left</span>
<a class="hover:text-primary transition-colors" href="/patient/home">البحث عن الأدوية</a>
<span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_left</span>
<span class="text-primary font-bold">أوجمنتين 1 جم (Augmentin 1g)</span>
</div>
</div>
<!-- Main Container -->
<div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-xl flex flex-col gap-space-xl">
<!-- Drug Hero Detail Card -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-lg lg:p-space-xl shadow-sm relative overflow-hidden">
<!-- Ambient decorative glow -->
<div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start relative z-10">
<!-- Medication Image Presentation -->
<div class="lg:col-span-4 flex flex-col gap-space-md">
<div class="w-full h-80 rounded-2xl bg-surface-container-low overflow-hidden relative shadow-sm group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" data-alt="Professional clinical pharmaceutical product photograph of an Augmentin 1g tablet packaging box and foil blister pack, soft clean hospital studio lighting, soft red brand reflection accents, minimalist pure white medical counter background, high resolution 8k" src="{{ asset('assets/photo-placeholder.svg') }}"/>
<div class="absolute top-space-md right-space-md bg-surface-container-lowest/95 backdrop-blur-md px-space-md py-1 rounded-full shadow-sm flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-sm text-label-sm text-on-surface font-semibold">متوفر في صيدليات محددة</span>
</div>
<div class="absolute bottom-space-md left-space-md bg-inverse-surface/80 backdrop-blur-md text-inverse-on-surface px-space-sm py-0.5 rounded-lg font-label-sm text-label-sm">
              AUG-1000
            </div>
</div>
<!-- Quick Specifications Grid -->
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-sm bg-surface-container-low rounded-xl">
<p class="font-label-sm text-label-sm text-on-surface-variant m-0">الشكل الصيدلاني</p>
<p class="font-label-lg text-label-lg text-on-surface font-bold m-0 mt-0.5">أقراص مغلفة</p>
</div>
<div class="p-space-sm bg-surface-container-low rounded-xl">
<p class="font-label-sm text-label-sm text-on-surface-variant m-0">حجم العبوة</p>
<p class="font-label-lg text-label-lg text-on-surface font-bold m-0 mt-0.5">14 قرص / شريطين</p>
</div>
</div>
</div>
<!-- Medication Core Info -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex flex-wrap items-center gap-space-sm">
<span class="px-space-md py-0.5 bg-primary/10 text-primary rounded-full font-label-md text-label-md font-bold">
                مضاد حيوي واسع المجال
              </span>
<span class="px-space-md py-0.5 bg-surface-container-high text-on-surface-variant rounded-full font-label-md text-label-md">
                كود التصنيف الطبي: J01CR02
              </span>
</div>
<div class="mt-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold m-0 leading-tight">
                أوجمنتين 1 جم
              </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant font-medium m-0 mt-1" dir="ltr">
                Augmentin 1000 mg (Amoxicillin / Clavulanic Acid)
              </p>
</div>
</div>
<!-- Scientific Formulation Details -->
<div class="p-space-md bg-surface-container-low rounded-2xl flex flex-col gap-space-sm">
<div class="flex items-center gap-space-sm text-primary">
<span class="material-symbols-outlined text-[20px]">science</span>
<span class="font-label-lg text-label-lg font-bold">التركيبة والاسم العلمي المعتمد</span>
</div>
<p class="font-body-md text-body-md text-on-surface m-0 leading-relaxed">
              أموكسيسيلين ثلاثي الهيدرات (875 ملجم) + حمض الكلافولانيك في صورة كلافولانات البوتاسيوم (125 ملجم) بإجمالي تركيز فعال 1000 ملجم (1 جم) لكل قرص علاجي.
            </p>
</div>
<!-- Mandatory Prescription Notice (Clinical Assurance) -->
<div class="bg-secondary-container/10 p-space-md rounded-2xl flex items-start gap-space-md">
<div class="w-10 h-10 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shrink-0 shadow-sm mt-0.5">
<span class="material-symbols-outlined text-[24px]">maps_ugc</span>
</div>
<div class="flex flex-col gap-0.5">
<h2 class="font-headline-sm text-headline-sm text-secondary font-bold m-0">
                تنبيه طبي إلزامي
              </h2>
<p class="font-body-sm text-body-sm text-on-surface font-medium m-0 leading-relaxed">
                هذا الدواء يتطلب وجود وصفة طبية إلكترونية سارية ومعتمدة من طبيب مرخص عبر نظام الوصفة الإلكترونية المصرية أو صورة واضحة لوصفة رسمية مختومة لضمان السلامة العلاجية وفق لوائح هيئة الدواء المصرية.
              </p>
</div>
</div>
<!-- Quick Metrics Bar -->
<div class="pt-space-sm flex flex-wrap items-center justify-between gap-space-md">
<div class="flex items-center gap-space-lg">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">السعر الرسمي الموحد</span>
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg text-primary font-bold">58.00</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">ج.م</span>
</div>
</div>
<div class="h-10 w-[1px] bg-surface-container-high hidden sm:block"></div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الصيدليات المجاورة</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">4 صيدليات متوفرة</span>
</div>
</div>
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px]">verified</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">دواء أصلي ومسجل رسمياً</span>
</div>
</div>
</div>
</div>
</div>
<!-- Available Nearby Pharmacies Section -->
<div class="flex flex-col gap-space-lg">
<!-- Section Header with Filters -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div>
<div class="flex items-center gap-space-xs text-primary mb-1">
<span class="material-symbols-outlined text-[20px]">near_me</span>
<span class="font-label-lg text-label-lg font-bold">الموقع الجغرافي الحالي: المنصورة، شارع 23 يوليو</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold m-0">
            الصيدليات التي يتوفر لديها هذا الدواء بالقرب منك
          </h2>
<p class="font-body-md text-body-md text-on-surface-variant m-0 mt-1">
            اختر الصيدلية الأنسب من حيث المسافة ومستوى المخزون لطلب الحجز أو التوصيل الفوري.
          </p>
</div>
<!-- Filter Tags -->
<div class="flex items-center gap-space-xs self-start md:self-auto bg-surface-container-low p-1 rounded-xl">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-lowest text-on-surface font-label-md text-label-md font-bold shadow-sm transition-all">الأقرب مسافة</button>
<button class="px-space-md py-1.5 rounded-lg text-on-surface-variant hover:text-on-surface font-label-md text-label-md font-semibold transition-all">الأعلى مخزوناً</button>
</div>
</div>
<!-- Pharmacies Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg">
<!-- Pharmacy Card 1: صيدلية صيدلية الشفاء الحديثة - فرع المنصورة -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between gap-space-lg relative overflow-hidden group">
<div class="absolute top-0 right-0 left-0 h-1.5 bg-primary"></div>
<div class="flex flex-col gap-space-md">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary font-bold text-headline-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">local_pharmacy</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold m-0">صيدلية صيدلية الشفاء الحديثة</h3>
<span class="material-symbols-outlined text-primary text-[18px]" title="معتمدة">check_circle</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">فرع شارع عمر لطفي - تقاطع الجمهورية</span>
</div>
</div>
<span class="px-space-sm py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                مفتوح الآن 24/7
              </span>
</div>
<!-- Pharmacy Metadata Row -->
<div class="grid grid-cols-3 gap-space-xs p-space-sm bg-surface-container-low rounded-xl text-center">
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">distance</span>
                  المسافة
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">1.2 كم</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  وقت الوصول
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">6 دقائق</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">inventory_2</span>
                  المخزون
                </span>
<span class="font-label-lg text-label-lg text-primary font-bold">متوفر 14 علبة</span>
</div>
</div>
<!-- Service Details -->
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5 text-emerald-800 bg-emerald-100/50 px-2 py-1 rounded-md">
<span class="material-symbols-outlined text-[16px]">electric_moped</span>
<span>توصيل سريع متاح (خلال 30 دقيقة)</span>
</div>
<div class="flex items-center gap-1 text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
<span>استلام فوري متاح</span>
</div>
</div>
</div>
<!-- Bottom Action Bar -->
<div class="pt-space-sm flex items-center justify-between gap-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">السعر الإجمالي</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">58.00 ج.م</span>
</div>
<a class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary hover:bg-secondary transition-all font-label-lg text-label-lg font-bold flex items-center gap-space-xs shadow-sm hover:shadow-md" href="/patient/orders/new">
<span>اختيار واطلب الآن</span>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</a>
</div>
</div>
<!-- Pharmacy Card 2: صيدلية الدواء المتميزة - حي السلام -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between gap-space-lg relative overflow-hidden group">
<div class="absolute top-0 right-0 left-0 h-1.5 bg-surface-container-highest"></div>
<div class="flex flex-col gap-space-md">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary font-bold text-headline-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">vaccines</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold m-0">صيدلية الدواء المتميزة</h3>
<span class="material-symbols-outlined text-primary text-[18px]" title="معتمدة">check_circle</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">فرع حي السلام - شارع سعد زغلول</span>
</div>
</div>
<span class="px-space-sm py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                مفتوح الآن
              </span>
</div>
<!-- Pharmacy Metadata Row -->
<div class="grid grid-cols-3 gap-space-xs p-space-sm bg-surface-container-low rounded-xl text-center">
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">distance</span>
                  المسافة
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">2.8 كم</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  وقت الوصول
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">9 دقائق</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">inventory_2</span>
                  المخزون
                </span>
<span class="font-label-lg text-label-lg text-primary font-bold">متوفر 8 علب</span>
</div>
</div>
<!-- Service Details -->
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5 text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>
<span>توصيل متاح حتى 11:00 م</span>
</div>
<div class="flex items-center gap-1 text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
<span>جاهز للتجهيز الفوري</span>
</div>
</div>
</div>
<!-- Bottom Action Bar -->
<div class="pt-space-sm flex items-center justify-between gap-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">السعر الإجمالي</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">58.00 ج.م</span>
</div>
<a class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary hover:bg-secondary transition-all font-label-lg text-label-lg font-bold flex items-center gap-space-xs shadow-sm hover:shadow-md" href="/patient/orders/new">
<span>اختيار واطلب الآن</span>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</a>
</div>
</div>
<!-- Pharmacy Card 3: صيدلية زهرة النيل - حي النور -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between gap-space-lg relative overflow-hidden group">
<div class="absolute top-0 right-0 left-0 h-1.5 bg-surface-container-highest"></div>
<div class="flex flex-col gap-space-md">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary font-bold text-headline-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">health_and_safety</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold m-0">صيدلية زهرة النيل</h3>
<span class="material-symbols-outlined text-primary text-[18px]" title="معتمدة">check_circle</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">فرع حي النور - شارع الجمهورية</span>
</div>
</div>
<span class="px-space-sm py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                مفتوح الآن
              </span>
</div>
<!-- Pharmacy Metadata Row -->
<div class="grid grid-cols-3 gap-space-xs p-space-sm bg-surface-container-low rounded-xl text-center">
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">distance</span>
                  المسافة
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">3.5 كم</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  وقت الوصول
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">12 دقيقة</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">inventory_2</span>
                  المخزون
                </span>
<span class="font-label-lg text-label-lg text-primary font-bold">متوفر 5 علب</span>
</div>
</div>
<!-- Service Details -->
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5 text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
<span>إغلاق في 01:00 ص</span>
</div>
<div class="flex items-center gap-1 text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
<span>استلام فوري متاح</span>
</div>
</div>
</div>
<!-- Bottom Action Bar -->
<div class="pt-space-sm flex items-center justify-between gap-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">السعر الإجمالي</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">58.00 ج.م</span>
</div>
<a class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary hover:bg-secondary transition-all font-label-lg text-label-lg font-bold flex items-center gap-space-xs shadow-sm hover:shadow-md" href="/patient/orders/new">
<span>اختيار واطلب الآن</span>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</a>
</div>
</div>
<!-- Pharmacy Card 4: صيدلية المجتمع -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between gap-space-lg relative overflow-hidden group">
<div class="absolute top-0 right-0 left-0 h-1.5 bg-surface-container-highest"></div>
<div class="flex flex-col gap-space-md">
<div class="flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary font-bold text-headline-sm shrink-0">
<span class="material-symbols-outlined text-[28px]">domain</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold m-0">صيدلية المجتمع</h3>
<span class="material-symbols-outlined text-primary text-[18px]" title="معتمدة">check_circle</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">فرع شارع قناة السويس - مجمع الرعاية الطبية</span>
</div>
</div>
<span class="px-space-sm py-1 bg-emerald-50 text-emerald-700 rounded-full font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                مفتوح الآن 24/7
              </span>
</div>
<!-- Pharmacy Metadata Row -->
<div class="grid grid-cols-3 gap-space-xs p-space-sm bg-surface-container-low rounded-xl text-center">
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">distance</span>
                  المسافة
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">4.1 كم</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">schedule</span>
                  وقت الوصول
                </span>
<span class="font-label-lg text-label-lg text-on-surface font-bold">14 دقيقة</span>
</div>
<div class="flex flex-col items-center">
<span class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-0.5">
<span class="material-symbols-outlined text-[14px]">inventory_2</span>
                  المخزون
                </span>
<span class="font-label-lg text-label-lg text-primary font-bold">متوفر 19 علبة</span>
</div>
</div>
<!-- Service Details -->
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md">
<div class="flex items-center gap-1.5 text-emerald-800 bg-emerald-100/50 px-2 py-1 rounded-md">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>أعلى مخزون احتياطي</span>
</div>
<div class="flex items-center gap-1 text-on-surface font-bold">
<span class="material-symbols-outlined text-[16px] text-primary">storefront</span>
<span>استلام فوري متاح</span>
</div>
</div>
</div>
<!-- Bottom Action Bar -->
<div class="pt-space-sm flex items-center justify-between gap-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant block">السعر الإجمالي</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">58.00 ج.م</span>
</div>
<a class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary hover:bg-secondary transition-all font-label-lg text-label-lg font-bold flex items-center gap-space-xs shadow-sm hover:shadow-md" href="/patient/orders/new">
<span>اختيار واطلب الآن</span>
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</a>
</div>
</div>
</div>
</div>
<!-- Additional Clinical Guidance Card -->
<div class="w-full bg-surface-container-low rounded-2xl p-space-lg mb-space-xl flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-lowest text-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[28px]">support_agent</span>
</div>
<div class="flex flex-col">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold m-0">هل تحتاج لاستشارة صيدلانية قبل استلام الدواء؟</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-0.5">
            صيادلتنا المعتمدون متاحون للإجابة على استفسارات الجرعات الدوائية، التعارضات الغذائية، وطريقة الحفظ.
          </p>
</div>
</div>
<a class="px-space-lg py-space-sm rounded-xl bg-surface-container-lowest text-on-surface hover:text-primary hover:bg-surface-container transition-all font-label-lg text-label-lg font-bold shrink-0 shadow-sm" href="/patient/home">
        التحدث مع صيدلي مرخص
      </a>
</div>
</div>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
