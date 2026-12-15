@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased')
@push('head')
<script id="tailwind-config">tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "on-tertiary-container": "#dbd8d7",
        "secondary-fixed-dim": "#ffb4ab",
        "on-tertiary-fixed": "#1c1b1b",
        "surface-variant": "#e2e2e3",
        "surface": "#f9f9fa",
        "on-secondary-fixed-variant": "#93000d",
        "error": "#ba1a1a",
        "primary-container": "#b91c1c",
        "inverse-on-surface": "#f0f1f2",
        "surface-container-highest": "#e2e2e3",
        "on-surface": "#1a1c1d",
        "primary-fixed-dim": "#ffb4ab",
        "on-primary-fixed-variant": "#93000b",
        "secondary-fixed": "#ffdad6",
        "tertiary": "#474646",
        "on-secondary-container": "#fffbff",
        "primary-fixed": "#ffdad6",
        "inverse-primary": "#ffb4ab",
        "on-error": "#ffffff",
        "on-background": "#1a1c1d",
        "on-surface-variant": "#5b403d",
        "tertiary-fixed": "#e5e2e1",
        "secondary-container": "#de2e2c",
        "primary": "#93000b",
        "error-container": "#ffdad6",
        "tertiary-container": "#5f5e5e",
        "on-primary": "#ffffff",
        "secondary": "#b90c17",
        "on-tertiary": "#ffffff",
        "surface-container-high": "#e8e8e9",
        "outline": "#8f6f6c",
        "surface-tint": "#b91c1c",
        "outline-variant": "#e4beb9",
        "on-primary-container": "#ffcdc7",
        "surface-dim": "#dadadb",
        "inverse-surface": "#2f3132",
        "on-error-container": "#93000a",
        "tertiary-fixed-dim": "#c8c6c5",
        "surface-container": "#eeeeef",
        "on-secondary-fixed": "#410002",
        "background": "#f9f9fa",
        "surface-bright": "#f9f9fa",
        "on-primary-fixed": "#410002",
        "surface-container-lowest": "#ffffff",
        "on-tertiary-fixed-variant": "#474746",
        "surface-container-low": "#f3f3f4",
        "on-secondary": "#ffffff"
      },
      "borderRadius": {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      "spacing": {
        "space-xl": "2.5rem",
        "space-lg": "1.5rem",
        "space-sm": "0.5rem",
        "space-md": "1rem",
        "margin-mobile": "1.25rem",
        "margin": "3rem",
        "gutter": "1.5rem",
        "gutter-mobile": "1rem",
        "space-xs": "0.25rem"
      },
      "fontFamily": {
        "body-md": ["Cairo"],
        "label-md": ["Cairo"],
        "body-lg": ["Cairo"],
        "headline-md": ["Cairo"],
        "label-sm": ["Cairo"],
        "headline-lg": ["Cairo"],
        "headline-lg-mobile": ["Cairo"],
        "headline-sm": ["Cairo"],
        "body-sm": ["Cairo"],
        "label-lg": ["Cairo"],
        "display-lg-mobile": ["Cairo"],
        "display-lg": ["Cairo"]
      },
      "fontSize": {
        "body-md": ["16px", {"lineHeight": "26px", "fontWeight": "400"}],
        "label-md": ["12px", {"lineHeight": "18px", "fontWeight": "600"}],
        "body-lg": ["18px", {"lineHeight": "30px", "fontWeight": "500"}],
        "headline-md": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "label-sm": ["11px", {"lineHeight": "16px", "fontWeight": "700"}],
        "headline-lg": ["32px", {"lineHeight": "42px", "fontWeight": "700"}],
        "headline-lg-mobile": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "headline-sm": ["20px", {"lineHeight": "30px", "fontWeight": "600"}],
        "body-sm": ["14px", {"lineHeight": "22px", "fontWeight": "400"}],
        "label-lg": ["14px", {"lineHeight": "20px", "fontWeight": "600"}],
        "display-lg-mobile": ["30px", {"lineHeight": "40px", "fontWeight": "800"}],
        "display-lg": ["40px", {"lineHeight": "52px", "fontWeight": "800"}]
      }
    }
  }
}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><div class="flex items-center gap-space-sm"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></div><nav class="hidden md:flex items-center gap-space-xs"><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" href="/">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#pharmacies">الصيدليات</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" href="#how-it-works">كيف تعمل</a></nav></div><div class="flex items-center gap-space-sm"><a class="inline-flex items-center px-space-sm sm:px-space-md py-2.5 rounded-xl text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-low transition-all whitespace-nowrap" href="/login/patient">تسجيل الدخول</a><a class="inline-flex items-center px-space-md py-2.5 bg-primary-container hover:bg-secondary-container text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-sm transition-all" href="/register">إنشاء حساب</a></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<!-- Toast Notification Alert -->
<div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-space-sm bg-inverse-surface text-inverse-on-surface px-space-lg py-space-md rounded-xl shadow-xl" id="toastNotification">
<span class="material-symbols-outlined text-primary-fixed text-[22px]">info</span>
<span class="font-body-md text-body-md text-inverse-on-surface font-medium" id="toastMessage">تم تحديد موقعك الحالي بنجاح</span>
</div>
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin space-y-12 pb-20">
<!-- 1. Hero & Welcome Section -->
<section class="relative rounded-2xl overflow-hidden bg-gradient-to-l from-surface-container-low via-surface-container-lowest to-secondary-fixed/30 p-space-lg sm:p-space-xl lg:p-12 shadow-sm">
<div class="absolute -top-16 -left-16 w-64 h-64 bg-primary-fixed-dim/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-16 right-1/4 w-80 h-80 bg-secondary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-8 space-y-space-md">
<div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">verified</span>
<span>المنصة المعتمدة لصرف وطلب الأدوية الموثوقة</span>
</div>
<div class="space-y-space-xs">
<h1 class="font-display-lg text-display-lg text-on-surface font-extrabold tracking-tight">
              أهلاً بك في <span class="text-primary-container">دوائي</span>
</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">
              دواؤك أقرب إليك – خدمة موثوقة لربطك بأقرب الصيدليات المعتمدة وتوفير علاجك بسرعة وأمان مع التزام كامل بالمعايير الطبية المعتمدة.
            </p>
</div>
<!-- Quick Trust Metrics -->
<div class="flex flex-wrap items-center gap-space-sm pt-space-xs"><a class="inline-flex items-center gap-space-xs px-6 py-3 bg-primary-container hover:bg-secondary-container text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-sm transition-all active:scale-[0.98]" href="/register"><span class="material-symbols-outlined text-[20px]">person_add</span><span>إنشاء حساب مجاني</span></a><a class="inline-flex items-center gap-space-xs px-6 py-3 bg-surface-container-lowest text-primary-container hover:bg-surface-container-low font-label-lg text-label-lg font-bold rounded-xl shadow-sm transition-all" href="/login/patient"><span class="material-symbols-outlined text-[20px]">login</span><span>تسجيل الدخول</span></a></div>
<div class="pt-space-sm flex flex-wrap items-center gap-space-lg">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[20px]">local_shipping</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-medium">توصيل عاجل في أقل من 30 دقيقة</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[20px]">verified_user</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-medium">صيدليات مرخصة 100%</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[20px]">support_agent</span>
<span class="font-body-sm text-body-sm text-on-surface-variant font-medium">استشارات صيدلانية فورية</span>
</div>
</div>
</div>
<!-- Visual Brand Identity Spotlight -->
<div class="lg:col-span-4 flex justify-center lg:justify-end">
<div class="relative w-44 h-44 sm:w-56 sm:h-56 p-space-md bg-surface-container-lowest rounded-2xl shadow-md flex items-center justify-center">
<img alt="دوائي" class="w-full h-auto object-contain filter drop-shadow-sm" src="{{ asset('assets/logo/dawaa-wordmark.svg') }}"/>
<div class="absolute -bottom-3 bg-surface-container-lowest shadow-md px-space-md py-1 rounded-full flex items-center gap-1.5 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-sm text-label-sm font-semibold">الصيدليات متصلة الآن</span>
</div>
</div>
</div>
</div>
</section>
<!-- 2. Medicine Search & Interactive Filters Bar -->
<section class="space-y-space-md -mt-6">
<div class="bg-surface-container-lowest p-space-md sm:p-space-lg rounded-2xl shadow-md space-y-space-md">
<form class="flex flex-col sm:flex-row items-center gap-space-sm" id="medicineSearchForm" onsubmit="event.preventDefault(); window.handleSearchSubmit();">
<div class="relative w-full flex-1">
<span class="material-symbols-outlined absolute right-space-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[24px]">search</span>
<input class="w-full pr-12 pl-space-md py-3.5 bg-surface-container-low text-on-surface placeholder:text-on-surface-variant/70 rounded-xl font-body-md text-body-md outline-none focus:bg-surface-container-lowest transition-all" id="medicineSearchInput" placeholder="ابحث عن اسم الدواء الذي تحتاجه (مثال: بنادول، أوجمنتين، أوميبركس)..." type="text"/>
</div>
<button class="w-full sm:w-auto px-8 py-3.5 bg-primary-container hover:bg-secondary-container active:scale-[0.98] text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-sm transition-all flex items-center justify-center gap-space-xs cursor-pointer" type="submit">
<span class="material-symbols-outlined text-[20px]">search</span>
<span>بحث</span>
</button>
</form>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-start gap-space-xs pt-1"><span class="material-symbols-outlined text-[18px] text-primary shrink-0">info</span><span>البحث عن دواء وطلب الدواء يحتاجان حساباً على المنصة — <a class="text-primary font-bold hover:underline" href="/register">أنشئ حسابك في دقيقة</a> أو <a class="text-primary font-bold hover:underline" href="/login/patient">سجّل دخولك</a>.</span></p>
<!-- Quick Filters Chips -->
<div class="flex flex-wrap items-center gap-space-xs pt-1">
<span class="font-label-md text-label-md text-on-surface-variant font-medium ml-space-xs">أكثر الأدوية بحثاً:</span>
<button class="filter-chip px-space-md py-1.5 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-all flex items-center gap-1" onclick="window.applyFilter('مسكنات')" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">healing</span>
<span>مسكنات</span>
</button>
<button class="filter-chip px-space-md py-1.5 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-all flex items-center gap-1" onclick="window.applyFilter('مضادات حيوية')" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">medication</span>
<span>مضادات حيوية</span>
</button>
<button class="filter-chip px-space-md py-1.5 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-all flex items-center gap-1" onclick="window.applyFilter('فيتامينات')" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">vital_signs</span>
<span>فيتامينات</span>
</button>
<button class="filter-chip px-space-md py-1.5 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-all flex items-center gap-1" onclick="window.applyFilter('أدوية حساسية')" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">spa</span>
<span>أدوية حساسية</span>
</button>
<button class="filter-chip px-space-md py-1.5 rounded-full bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md transition-all flex items-center gap-1" onclick="window.applyFilter('أدوية ضغط وسكري')" type="button">
<span class="material-symbols-outlined text-[16px] text-primary">monitor_heart</span>
<span>أدوية ضغط وسكري</span>
</button>
</div>
</div>
</section>
<!-- 3. Nearby Pharmacies Section -->
<section class="space-y-space-lg" id="pharmacies">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-space-md">
<div class="space-y-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[24px]">local_pharmacy</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">الصيدليات القريبة منك</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">صيدليات معتمدة بالقرب من عنوانك ومجهزة لتأمين وصرف دوائك فوراً</p>
</div>
<!-- GPS Action Trigger -->
<div class="flex items-center gap-space-xs flex-wrap">
<button class="px-space-md py-2.5 bg-surface-container-lowest hover:bg-surface-container-low text-primary-container font-label-lg text-label-lg font-bold rounded-xl shadow-sm transition-all flex items-center gap-space-xs cursor-pointer active:scale-95" id="gpsLocationBtn" onclick="window.locateUserPharmacies()" type="button">
<span class="material-symbols-outlined text-[20px] text-primary">near_me</span>
<span>ابحث عن صيدلية بالقرب مني</span>
</button>

</div>
</div>
<!-- Pharmacy Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
@forelse($pharmacies as $pharmacy)
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-space-md relative overflow-hidden group">
<div class="space-y-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div>
<span class="px-space-sm py-0.5 bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm rounded-md font-semibold inline-block mb-1.5">{{ $pharmacy->is_open ? 'مفتوحة الآن' : 'مغلقة حالياً' }}</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $pharmacy->name }}</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-amber-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface font-bold">{{ number_format((float) $pharmacy->rating, 1) }}</span>
</div>
</div>
<div class="w-full h-36 rounded-xl overflow-hidden bg-surface-container-low relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $pharmacy->name }}" src="{{ asset('assets/photo-placeholder.svg') }}"/>
<div class="absolute bottom-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm px-2.5 py-1 rounded-lg flex items-center gap-1 font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>
<span>رسوم التوصيل {{ dw_money($pharmacy->delivery_fee) }}</span>
</div>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">location_on</span>
<span class="truncate">{{ trim(($pharmacy->address ?: $pharmacy->area) . '، ' . $pharmacy->city, '، ') ?: 'العنوان غير مسجل' }}</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">call</span>
<span class="font-mono text-body-sm" dir="ltr">{{ $pharmacy->phone ?: '—' }}</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">schedule</span>
<span>{{ $pharmacy->is_open ? 'تستقبل الطلبات الآن' : 'لا تستقبل طلبات حالياً' }}</span>
</div>
</div>
</div>
<a class="w-full py-3 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs" href="/login/patient"><span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>اطلب من هذه الصيدلية</span></a>
</div>
@empty
<div class="col-span-full p-space-lg rounded-2xl bg-surface-container-lowest text-on-surface-variant font-body-sm text-body-sm">لا توجد صيدليات مفتوحة مسجلة حالياً.</div>
@endforelse
</section>
<!-- 4. How it works -->
<section class="space-y-space-lg" id="how-it-works">
<div class="space-y-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[24px]">route</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">كيف تعمل دوائي؟</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant">ثلاث خطوات من البحث عن دوائك حتى استلامه من صيدلية معتمدة قريبة منك.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">person_add</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">١. أنشئ حسابك</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">بريد إلكتروني ورقم هاتف وكلمة مرور، والحساب مجاني ويُفتح في الحال.</p>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">prescriptions</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">٢. ابحث أو ارفع وصفتك</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">دوّر على اسم الدواء، أو ارفع صورة الروشتة وخلي الصيدلي يجهّز لك البديل المتاح.</p>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-primary text-[24px]">local_shipping</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">٣. استلم دواءك</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">توصيل لباب البيت أو استلام من الصيدلية، مع متابعة حالة الطلب خطوة بخطوة.</p>
</div>
</div>
</section>

<!-- 5. Direct Order Action Banner -->
<section class="bg-gradient-to-r from-primary via-primary-container to-secondary-container text-on-primary rounded-2xl p-space-lg sm:p-space-xl shadow-lg relative overflow-hidden">
<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="space-y-space-xs text-center md:text-right max-w-xl">
<span class="px-space-md py-1 rounded-full bg-surface-container-lowest/20 text-on-primary font-label-sm text-label-sm inline-block">ابدأ في دقيقة</span>
<h3 class="font-headline-lg text-headline-lg font-bold text-on-primary">وصفتك أو دواؤك… على بعد خطوات</h3>
<p class="font-body-md text-body-md text-on-primary-container leading-relaxed">
            أنشئ حسابك المجاني، ابحث عن دوائك أو ارفع وصفتك، وأرسل الطلب لأقرب صيدلية معتمدة تصرفه لك في دقائق.
          </p>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-md w-full md:w-auto shrink-0"><a class="w-full sm:w-auto px-space-lg py-3.5 bg-surface-container-lowest text-primary hover:bg-surface-container-low font-label-lg text-label-lg font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-space-xs active:scale-95" href="/register"><span class="material-symbols-outlined text-[20px]">person_add</span><span>إنشاء حساب مجاني</span></a><a class="w-full sm:w-auto px-space-lg py-3.5 bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-on-primary font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs" href="/login/patient"><span class="material-symbols-outlined text-[20px]">login</span><span>تسجيل الدخول</span></a></div>
</div>
</section>
</div>
<!-- Floating join action --><aside class="fixed bottom-6 right-6 z-40"><a aria-label="إنشاء حساب" class="group relative flex items-center gap-space-sm bg-primary-container hover:bg-secondary-container text-on-primary pl-5 pr-4 py-3.5 rounded-full shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95" href="/register"><span class="material-symbols-outlined text-[24px]">person_add</span><span class="font-label-lg text-label-lg font-bold">أنشئ حسابك</span></a></aside>
<!-- Interactive JavaScript -->
<script>
    window.showToast = function(msg) {
      var toast = document.getElementById('toastNotification');
      var toastMsg = document.getElementById('toastMessage');
      if (!toast || !toastMsg) return;
      
      toastMsg.textContent = msg;
      toast.classList.remove('translate-y-24', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');
      
      clearTimeout(window._toastTimeout);
      window._toastTimeout = setTimeout(function() {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-24', 'opacity-0');
      }, 3500);
    };

    window.applyFilter = function(filterName) {
      var input = document.getElementById('medicineSearchInput');
      if (input) {
        input.value = filterName;
        input.focus();
      }
      window.showToast('تم تفعيل تصفية البحث: ' + filterName);
    };

    window.handleSearchSubmit = function() {
      var input = document.getElementById('medicineSearchInput');
      var term = input ? input.value.trim() : '';
      if (!term) {
        window.showToast('يرجى كتابة اسم الدواء أو المادة الفعالة للبحث.');
        return;
      }
      window.location.href = '/login/patient?q=' + encodeURIComponent(term);
    };

    window.locateUserPharmacies = function() {
      window.showToast('تحديد موقعك تلقائياً متاح بعد تسجيل الدخول، أو أنشئ حسابك الآن.');
    };

    window.orderFromPharmacy = function(pharmacyName) {
      window.showToast('تم اختيار ' + pharmacyName + '. جاري نقلك لسلة الأدوية...');
    };

    window.reorderMedicine = function(orderId, medicineName) {
      window.showToast('تمت إضافة ' + medicineName + ' من الطلب ' + orderId + ' إلى سلة الشراء.');
    };

    window.trackOrder = function(orderId) {
      window.showToast('جاري فتح شاشة التتبع المباشر للشحنة ' + orderId);
    };

    window.goToCheckoutModal = function(type) {
      window.location.href = (type === 'prescription') ? '/register' : '/login/patient';
    };
  </script>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
