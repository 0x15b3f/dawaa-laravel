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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">المريض</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-md sm:py-space-lg flex flex-col gap-space-lg">
<!-- Breadcrumb & Top Bar Navigation -->
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<nav class="flex items-center gap-space-xs font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="/patient/home">
<span class="material-symbols-outlined text-[16px]">home</span>
<span>الرئيسية</span>
</a>
<span class="material-symbols-outlined text-[14px]">chevron_left</span>
<a class="hover:text-primary transition-colors" href="/patient/orders">طلباتي</a>
<span class="material-symbols-outlined text-[14px]">chevron_left</span>
<span class="text-primary font-bold">طلب #ORD-9304</span>
</nav>
<div class="flex items-center gap-space-xs">
<button class="h-10 px-space-md bg-surface-container-lowest text-on-surface hover:bg-surface-container rounded-xl font-label-lg text-label-lg shadow-sm flex items-center gap-2 transition-all" onclick="window.print()">
<span class="material-symbols-outlined text-[18px]">print</span>
<span class="hidden sm:inline">طباعة الفاتورة</span>
</button>
<button class="h-10 px-space-md bg-surface-container-lowest text-on-surface-variant hover:text-primary rounded-xl font-label-lg text-label-lg shadow-sm flex items-center gap-2 transition-all">
<span class="material-symbols-outlined text-[18px]">share</span>
<span class="hidden sm:inline">مشاركة</span>
</button>
</div>
</div>
<!-- Order Header Hero Card -->
<div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest p-space-lg shadow-sm">
<div class="absolute -top-12 -left-12 w-64 h-64 bg-primary-container/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-3 flex-wrap">
<span class="px-space-sm py-1 rounded-full bg-primary-fixed text-primary font-label-md text-label-md font-bold">
              وصفة إلكترونية معتمدة
            </span>
<span class="text-on-surface-variant font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">schedule</span>
              اليوم، 02:45 مساءً
            </span>
</div>
<div class="flex items-baseline gap-3 flex-wrap">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">طلب #ORD-9304</h1>
<span class="font-body-md text-body-md text-on-surface-variant">تم الإنشاء في 24 مايو 2024</span>
</div>
</div>
<div class="flex items-center gap-space-md">
<div class="flex items-center gap-3 px-space-md py- space-sm py-2 rounded-xl bg-secondary-fixed/50">
<div class="relative flex items-center justify-center w-3.5 h-3.5">
<span class="absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75 animate-ping"></span>
<span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-secondary"></span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-secondary-fixed-variant">الحالة المباشرة</span>
<span class="font-headline-sm text-headline-sm text-secondary font-bold">قيد التجهيز في الصيدلية</span>
</div>
</div>
</div>
</div>
</div>
<!-- Stepper / Order Timeline Component -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">route</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">مسار تجهيز الطلب</h2>
</div>
<span class="font-label-md text-label-md text-on-surface-variant bg-surface-container-low px-space-sm py-1 rounded-full">
          المتوقع وصوله: اليوم خلال 45 دقيقة
        </span>
</div>
<!-- Horizontal Stepper (Desktop & Tablet) / Vertical (Mobile) -->
<div class="relative grid grid-cols-1 md:grid-cols-5 gap-space-md md:gap-2">
<!-- Step 1: Received (Completed) -->
<div class="flex md:flex-col items-center gap-space-sm relative group">
<div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-md shadow-primary/20 shrink-0 z-10">
<span class="material-symbols-outlined text-[22px]">check</span>
</div>
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">استلام الطلب</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">02:45 م (تم بنجاح)</span>
</div>
<div class="hidden md:block absolute top-6 right-1/2 w-full h-[3px] bg-primary -z-0"></div>
</div>
<!-- Step 2: Prescription Review (Completed) -->
<div class="flex md:flex-col items-center gap-space-sm relative group">
<div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-md shadow-primary/20 shrink-0 z-10">
<span class="material-symbols-outlined text-[22px]">check</span>
</div>
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">تدقيق الوصفة</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">02:50 م (د. نورهان)</span>
</div>
<div class="hidden md:block absolute top-6 right-1/2 w-full h-[3px] bg-primary -z-0"></div>
</div>
<!-- Step 3: Preparation (Current Active Pulse) -->
<div class="flex md:flex-col items-center gap-space-sm relative group">
<div class="relative flex items-center justify-center shrink-0 z-10">
<span class="absolute inline-flex h-14 w-14 rounded-full bg-primary-container opacity-40 animate-ping"></span>
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-lg shadow-primary-container/30">
<span class="material-symbols-outlined text-[24px]">inventory_2</span>
</div>
</div>
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold text-primary">تجهيز وتغليف بالصيدلية</span>
<span class="font-label-sm text-label-sm text-secondary font-semibold">جارٍ الآن</span>
</div>
<div class="hidden md:block absolute top-6 right-1/2 w-full h-[3px] bg-surface-container-highest -z-0"></div>
</div>
<!-- Step 4: Out for Delivery (Pending) -->
<div class="flex md:flex-col items-center gap-space-sm relative group opacity-60">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-tertiary shrink-0 z-10">
<span class="material-symbols-outlined text-[22px]">local_shipping</span>
</div>
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">خرج للتوصيل</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">في انتظار المندوب</span>
</div>
<div class="hidden md:block absolute top-6 right-1/2 w-full h-[3px] bg-surface-container-highest -z-0"></div>
</div>
<!-- Step 5: Delivered (Pending) -->
<div class="flex md:flex-col items-center gap-space-sm relative group opacity-60">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center text-tertiary shrink-0 z-10">
<span class="material-symbols-outlined text-[22px]">done_all</span>
</div>
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold text-on-surface">تم الاستلام بنجاح</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">الخطوة الختامية</span>
</div>
</div>
</div>
<!-- Live Notification Banner -->
<div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[20px]">verified_user</span>
<span>يقوم الصيدلي حالياً بمطابقة تواريخ الصلاحية وتغليف الدواء بعازل حراري لضمان سلامته التامة أثناء النقل.</span>
</div>
</div>
<!-- Main Content Grid: Medicine & Pharmacy Details (2/3) vs Payment & Summary (1/3) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Primary Column (8 Cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Pharmacy Details Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between flex-wrap gap-2">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">local_pharmacy</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">بيانات الصيدلية المنفذة</h3>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-high px-2.5 py-1 rounded-md">مرخصة من هيئة الدواء المصرية</span>
</div>
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md bg-surface-container-low rounded-xl p-space-md">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-xl bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[32px]">storefront</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">صيدلية صيدلية الشفاء الحديثة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">فرع حي الصحافة (تبعد 2.4 كم)</span>
<div class="flex items-center gap-1 mt-1 text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">call</span>
<span dir="ltr">01012345678</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<button class="flex-1 sm:flex-initial h-10 px-space-md bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>محادثة الصيدلي</span>
</button>
<a class="flex-1 sm:flex-initial h-10 px-space-md bg-primary text-on-primary hover:bg-secondary font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all" href="tel:920000000">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>اتصال مباشر</span>
</a>
</div>
</div>
</div>
<!-- Prescribed Items Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">medication</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">قائمة الأدوية المعتمدة</h3>
</div>
<span class="font-label-md text-label-md text-on-surface-variant">صنف واحد (1)</span>
</div>
<div class="flex flex-col gap-space-sm">
<!-- Medicine Item -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md bg-surface-container-low rounded-xl gap-space-md hover:bg-surface-container transition-all">
<div class="flex items-center gap-space-md min-w-0">
<div class="w-16 h-16 rounded-xl bg-surface-container-lowest p-1.5 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
<img class="w-full h-full object-contain rounded-lg" data-alt="Close up studio pharmaceutical photograph of Augmentin 1g antibiotic medicine packaging on clean clinical white background with soft diffused lighting, crisp focus, high contrast, red and white medical colors" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCyDIA8FBVBAR267rmh_Im9gdt10kTTNE-e1omwRVv-O7aj35-7vdGk7bRGmogeNs0tgRYXVYvVyBEBkyN7hC8VrBB-kL4z98yUJZpCtWDA-J4-nSLrWCz9hYarNph0n6aLnHU5yl1neLmtQmrjBYDJrOkTKuh0bvHvf29OvJfcJ9WFXHlJEqD2cnUvZnPcloPCyHtujryyKyNI-E6BF4IdKuKLC8Y3NEi2Plrm4Mdv"/>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">أوجمنتين 1 جم (Augmentin 1g)</span>
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">وصفة مقيدة</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">المادة الفعالة: أموكسيسيلين + كلافولانات البوتاسيوم</span>
<div class="flex items-center gap-4 mt-1 font-label-sm text-label-sm text-tertiary">
<span>كود الصنف: <span class="font-mono">MED-AUG-1029</span></span>
<span>•</span>
<span>الكمية: <strong class="text-on-surface font-bold">1 عبوة (14 قرص)</strong></span>
</div>
</div>
</div>
<div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center shrink-0 pt-2 sm:pt-0">
<span class="font-label-sm text-label-sm text-on-surface-variant sm:hidden">السعر الإجمالي</span>
<div class="flex flex-col items-end">
<span class="font-headline-sm text-headline-sm text-primary font-bold">57.50 <span class="text-label-md font-medium">ج.م</span></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">شامل ضريبة القيمة المضافة</span>
</div>
</div>
</div>
</div>
<!-- Dosage Instructions Alert -->
<div class="flex items-start gap-space-sm p-space-md bg-surface-container rounded-xl">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">info</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">إرشادات الصيدلي للمريض:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0">قرص واحد كل 12 ساعة بعد الطعام مباشرة. يُرجى إكمال كامل الكورس العلاجي المحدد لمدة 7 أيام دون انقطاع.</p>
</div>
</div>
</div>
<!-- Delivery & Recipient Details -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">location_on</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">تفاصيل التوصيل والاستلام</h3>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Recipient Profile -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-1">
<span class="material-symbols-outlined text-[18px]">person</span>
<span>المستلم</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">أحمد عبد الله</span>
<span class="font-body-md text-body-md text-on-surface-variant font-mono" dir="ltr">01012345678</span>
<span class="text-label-sm text-label-sm text-tertiary mt-2">الهوية الوطنية: 10****4982</span>
</div>
<!-- Delivery Address -->
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-1">
<span class="material-symbols-outlined text-[18px]">home_pin</span>
<span>عنوان التوصيل</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">المنصورة، الدقهلية، مصر</span>
<span class="font-body-md text-body-md text-on-surface-variant">حي الزهور - شارع أحمد ماهر - فيلا رقم 42</span>
<span class="text-label-sm text-label-sm text-secondary font-medium mt-2">ملاحظة للسائق: يرجى تسليم الدواء شخصياً والتأكد من سلامة التغليف.</span>
</div>
</div>
<!-- Location Map Preview with data-location -->
<div class="relative w-full h-44 rounded-xl overflow-hidden bg-surface-container-high" data-location="Al Malqa, Mansoura, Egypt" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCMMZsIqLdHpcKFJHIS3Gh8Yh5MZdNBwKTnMfFLfqj002v8viLW0hpAYs1ljCr_WCmrufVnN2vOCRLpsBDlq2ikEem9z5IPyagOu0f2b4k_EG-HQpU5AEv9VUDiw-UUMEXFgcjoG2PJpFFhpHPP--qr7sB4QPJdPeV92xOQvc-IBNhXXEbTMAxzpwgFv5nrHwNR7lrUAtgJm4vvcxNPnq3ffWWCjFsdfN2Z5BXRfMFp')">
<div class="absolute inset-0 bg-gradient-to-t from-on-background/70 via-transparent to-transparent flex items-end p-space-md">
<div class="flex items-center justify-between w-full text-on-tertiary">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-error">pin_drop</span>
<span class="font-label-lg text-label-lg font-bold">نقطة التوصيل: المنصورة - الزهور</span>
</div>
<span class="font-label-sm text-label-sm bg-surface-container-lowest/20 backdrop-blur px-2 py-1 rounded">دقة العنوان: 100%</span>
</div>
</div>
</div>
</div>
</div>
<!-- Secondary Column: Payment, Summary & Actions (4 Cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Order Summary & Invoice Breakdown -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">ملخص الحساب</h3>
<span class="material-symbols-outlined text-primary text-[22px]">receipt_long</span>
</div>
<div class="flex flex-col gap-3 font-body-md text-body-md">
<div class="flex items-center justify-between text-on-surface-variant">
<span>إجمالي قيمة الأدوية (1)</span>
<span>50.00 ج.م</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<div class="flex items-center gap-1">
<span>رسوم التوصيل السريع</span>
<span class="material-symbols-outlined text-[16px] text-tertiary">bolt</span>
</div>
<span>8.00 ج.م</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<span>ضريبة القيمة المضافة (15%)</span>
<span>8.70 ج.م</span>
</div>
<div class="h-px bg-surface-container-highest my-1"></div>
<div class="flex items-baseline justify-between pt-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold">المبلغ الإجمالي</span>
<div class="flex items-baseline gap-1">
<span class="font-display-lg text-display-lg text-primary font-black">66.70</span>
<span class="font-label-lg text-label-lg text-primary font-bold">ج.م</span>
</div>
</div>
</div>
<!-- Payment Method Badge -->
<div class="p-space-md bg-surface-container-low rounded-xl flex items-center justify-between mt-2">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-primary text-[24px]">credit_card</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">بطاقة مدى (Mada)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-mono">•••• 8841</span>
</div>
</div>
<div class="flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>مسدد</span>
</div>
</div>
<!-- Quick Action Buttons -->
<div class="flex flex-col gap-space-sm mt-space-sm">
<button class="w-full h-12 bg-primary text-on-primary hover:bg-secondary rounded-xl font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-sm transition-all" onclick="window.print()">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>تحميل الفاتورة الضريبية (PDF)</span>
</button>
<button class="w-full h-11 bg-surface-container hover:bg-error-container text-error rounded-xl font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 transition-all" onclick="openCancelModal()">
<span class="material-symbols-outlined text-[18px]">cancel</span>
<span>طلب إلغاء الطلب</span>
</button>
</div>
</div>
<!-- Medical Assurance & Support Box -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">مركز الرعاية والمساعدة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">متاح على مدار الساعة</span>
</div>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0">
            إذا كان لديك أي استفسار طبي بخصوص تفاعلات الدواء أو تريد تعديل موعد التسليم، يمكنك التواصل مع الصيدلي المناوب فوراً.
          </p>
<a class="h-10 px-space-md bg-surface-container-high hover:bg-surface-container-highest text-on-surface rounded-xl font-label-lg text-label-lg flex items-center justify-center gap-2 transition-all" href="/patient/home">
<span class="material-symbols-outlined text-[18px]">headset_mic</span>
<span>مساعدة فورية</span>
</a>
</div>
</div>
</div>
</div>
<!-- Cancel Order Modal Placeholder (Triggered via JS) -->
<div class="hidden fixed inset-0 z-50 flex items-center justify-center bg-on-background/40 backdrop-blur-sm p-4" id="cancelModal">
<div class="bg-surface-container-lowest rounded-2xl max-w-md w-full p-space-lg shadow-xl flex flex-col gap-space-md">
<div class="w-12 h-12 rounded-full bg-error-container text-error flex items-center justify-center mx-auto">
<span class="material-symbols-outlined text-[28px]">warning</span>
</div>
<div class="text-center flex flex-col gap-1">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">هل أنت متأكد من إلغاء الطلب؟</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">الطلب قيد التجهيز بالفعل في صيدلية صيدلية الشفاء. قد يتم تطبيق رسوم استرجاع في حال تم تغليف الدواء بالكامل.</p>
</div>
<div class="flex items-center gap-space-sm pt-2">
<button class="flex-1 h-11 bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-lg text-label-lg rounded-xl transition-all" onclick="closeCancelModal()">
          تراجع
        </button>
<button class="flex-1 h-11 bg-error text-on-error hover:bg-error/90 font-label-lg text-label-lg font-bold rounded-xl transition-all" onclick="confirmCancel()">
          تأكيد الإلغاء
        </button>
</div>
</div>
</div>
<script>
    function openCancelModal() {
      document.getElementById('cancelModal').classList.remove('hidden');
    }
    function closeCancelModal() {
      document.getElementById('cancelModal').classList.add('hidden');
    }
    function confirmCancel() {
      alert('تم تقديم طلب الإلغاء إلى الصيدلي للمراجعة.');
      closeCancelModal();
    }
  </script>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary font-bold">دوائي</span><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
