@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary-fixed-dim":"#ffb4ab","inverse-primary":"#ffb4ab","error":"#ba1a1a","tertiary-fixed-dim":"#c8c6c5","on-secondary-fixed":"#410002","secondary-container":"#de2e2c","on-secondary-container":"#fffbff","surface-container-high":"#e8e8e9","inverse-on-surface":"#f0f1f2","on-tertiary-fixed-variant":"#474746","on-secondary":"#ffffff","outline":"#8f6f6c","surface":"#f9f9fa","on-error":"#ffffff","on-surface-variant":"#5b403d","on-primary-fixed-variant":"#93000b","on-surface":"#1a1c1d","secondary-fixed-dim":"#ffb4ab","surface-container-lowest":"#ffffff","on-background":"#1a1c1d","on-primary":"#ffffff","surface-bright":"#f9f9fa","on-tertiary":"#ffffff","background":"#f9f9fa","primary-fixed":"#ffdad6","on-tertiary-fixed":"#1c1b1b","surface-container":"#eeeeef","tertiary-fixed":"#e5e2e1","surface-container-highest":"#e2e2e3","on-secondary-fixed-variant":"#93000d","secondary":"#b90c17","primary-container":"#b91c1c","on-tertiary-container":"#dbd8d7","surface-variant":"#e2e2e3","surface-container-low":"#f3f3f4","inverse-surface":"#2f3132","secondary-fixed":"#ffdad6","on-error-container":"#93000a","outline-variant":"#e4beb9","primary":"#93000b","on-primary-fixed":"#410002","tertiary-container":"#5f5e5e","surface-tint":"#b91c1c","surface-dim":"#dadadb","on-primary-container":"#ffcdc7","tertiary":"#474646","error-container":"#ffdad6"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"gutter":"1.5rem","space-md":"1rem","margin":"3rem","space-lg":"1.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-xl":"2.5rem","margin-mobile":"1.25rem","space-sm":"0.5rem"},"fontFamily":{"label-sm":["Cairo"],"headline-sm":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"label-md":["Cairo"],"body-sm":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"display-lg":["Cairo"],"headline-lg-mobile":["Cairo"],"label-lg":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}]}}}}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 w-full px-gutter flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-lg shrink-0"><div class="flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">دوائي</span><span class="font-label-sm text-label-sm text-primary-container font-semibold -mt-space-xs">بوابة الصيدليات المعتمدة</span></div></div><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-lg shadow-sm"><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-dashboard" href="/pharmacy/dashboard">لوحة التحكم</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="medications-and-inventory" href="/pharmacy/inventory">الأدوية والمخزون</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="patient-orders" href="/pharmacy/orders">طلبات المرضى</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-reports" href="/pharmacy/reports">التقارير</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-profile" href="/pharmacy/dashboard">بيانات الصيدلية</a></nav></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="التنبيهات الطبية والمخزون" class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[24px]">notifications</span><span class="absolute top-2 left-2 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="hidden sm:flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-xs rounded-xl"><div class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></div><div class="flex flex-col text-right"><span class="font-label-md text-label-md text-on-surface font-semibold">صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">متصل بالمنظومة</span></div></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><a aria-label="تسجيل الخروج" class="flex items-center gap-space-xs px-space-md py-space-sm rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="pharmacy-login" href="/pharmacy/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden md:inline font-semibold">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-background min-h-screen"><div class="flex flex-col w-full">
<!-- Main Container constrained to standard grid with relaxed margins -->
<div class="w-full max-w-[1280px] mx-auto px-gutter-mobile md:px-gutter py-space-lg flex flex-col gap-space-xl">
<!-- Page Header & Global Filter Bar -->
<section class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
<span>بوابة الصيدليات</span>
<span class="material-symbols-outlined text-[14px]">chevron_left</span>
<span>صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }} ({{ auth()->user()->pharmacy->city ?? '—' }} - {{ auth()->user()->license_no ?? '—' }})</span>
<span class="material-symbols-outlined text-[14px]">chevron_left</span>
<span class="text-primary font-bold">التقارير التحليلية</span>
</div>
<div class="flex items-center gap-space-sm mt-space-xs">
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">تقارير المبيعات والأداء والتحليلات الصيدلانية</h1>
<span class="hidden md:inline-flex items-center px-space-sm py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-label-sm text-label-sm">
            مُحدّث فورياً
          </span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-3xl">
          تحليل شامل لتدفق الإيرادات، معدلات صرف الوصفات الطبية، حركة المخزون، والأدوية الأكثر طلباً وفقاً لمعايير الهيئة العامة للغذاء والدواء.
        </p>
</div>
<!-- Header Action Controls & Date Switcher -->
<div class="flex flex-wrap items-center gap-space-sm">
<!-- Date Segment Selector -->
<div class="bg-surface-container-low p-1 rounded-xl flex items-center shadow-sm">
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" type="button">اليوم</button>
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" type="button">آخر 7 أيام</button>
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md bg-surface-container-lowest text-primary font-bold shadow-sm transition-all" type="button">هذا الشهر</button>
<button class="px-space-md py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all" type="button">الربع السنوي</button>
<button class="px-space-sm py-1.5 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-all flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[16px]">calendar_month</span>
<span class="hidden sm:inline">مخصص</span>
</button>
</div>
<div class="flex items-center gap-space-xs">
<!-- Export Button -->
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-xl bg-surface-container-lowest text-on-surface font-label-lg text-label-lg shadow-sm hover:bg-surface-container-low transition-all" id="exportMenuButton" type="button">
<span class="material-symbols-outlined text-[18px] text-on-surface-variant">file_download</span>
<span>تصدير</span>
</button>
<!-- Print Certified Button -->
<button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-secondary-container transition-all" onclick="window.print()" type="button">
<span class="material-symbols-outlined text-[18px]">print</span>
<span>طباعة التقرير الرسمي</span>
</button>
</div>
</div>
</section>
<!-- KPI Metrics Row (5 Cards) -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-space-md">
<!-- 1. Total Revenue -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي المبيعات والإيراد</span>
<span class="p-2 rounded-xl bg-primary-fixed/40 text-primary">
<span class="material-symbols-outlined text-[20px]">payments</span>
</span>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">148,650</span>
<span class="font-label-md text-label-md text-on-surface-variant">ج.م</span>
</div>
<div class="flex items-center justify-between mt-space-xs pt-space-xs">
<div class="flex items-center gap-1 text-emerald-600 font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[14px]">trending_up</span>
<span>+14.2%</span>
<span class="text-on-surface-variant font-normal">عن الشهر السابق</span>
</div>
<!-- Mini Sparkline SVG -->
<svg class="w-16 h-6 text-emerald-500 overflow-visible" fill="none" stroke="currentColor" stroke-width="2" viewbox="0 0 64 24">
<path d="M1 20 L15 17 L28 19 L42 9 L54 11 L63 2" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
</div>
</div>
</div>
<!-- 2. Total Orders & Prescriptions -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">الطلبات المنفذة</span>
<span class="p-2 rounded-xl bg-surface-container-high text-on-surface">
<span class="material-symbols-outlined text-[20px]">receipt_long</span>
</span>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">1,842</span>
<span class="font-label-md text-label-md text-on-surface-variant">طلب</span>
</div>
<div class="flex items-center gap-space-xs mt-space-xs font-label-sm text-label-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1 text-primary font-semibold">
<span class="w-2 h-2 rounded-full bg-primary"></span> 1,120 وصفة
            </span>
<span>•</span>
<span class="inline-flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-surface-container-highest"></span> 722 OTC
            </span>
</div>
</div>
</div>
<!-- 3. Average Order Value -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">متوسط قيمة الطلب (AOV)</span>
<span class="p-2 rounded-xl bg-surface-container-high text-on-surface">
<span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
</span>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">80.70</span>
<span class="font-label-md text-label-md text-on-surface-variant">ج.م</span>
</div>
<div class="flex items-center gap-1 text-emerald-600 font-label-sm text-label-sm font-semibold mt-space-xs">
<span class="material-symbols-outlined text-[14px]">arrow_upward</span>
<span>+5.4%</span>
<span class="text-on-surface-variant font-normal">ارتفاع بالقيمة الشرائية</span>
</div>
</div>
</div>
<!-- 4. Dispensing Speed -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">سرعة صرف وتجهيز الطلب</span>
<span class="p-2 rounded-xl bg-surface-container-high text-on-surface">
<span class="material-symbols-outlined text-[20px]">timer</span>
</span>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">12.4</span>
<span class="font-label-md text-label-md text-on-surface-variant">دقيقة</span>
</div>
<div class="flex items-center gap-1 text-emerald-600 font-label-sm text-label-sm font-semibold mt-space-xs">
<span class="material-symbols-outlined text-[14px]">bolt</span>
<span>تحسن 18%</span>
<span class="text-on-surface-variant font-normal">عن هدف 15 د</span>
</div>
</div>
</div>
<!-- 5. هيئة الدواء المصرية RSD Compliance -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">الامتثال لنظام الشراء الموحد (هيئة الدواء المصرية)</span>
<span class="p-2 rounded-xl bg-emerald-50 text-emerald-700">
<span class="material-symbols-outlined text-[20px]">verified</span>
</span>
</div>
<div class="mt-space-sm">
<div class="flex items-baseline gap-1">
<span class="font-headline-lg text-headline-lg font-bold text-emerald-700">99.8%</span>
<span class="font-label-md text-label-md text-emerald-600">امتثال كامل</span>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm mt-space-xs">
<span class="material-symbols-outlined text-[14px] text-emerald-600">cloud_done</span>
<span>تتبع دوائي متصل لحظياً</span>
</div>
</div>
</div>
</section>
<!-- Visual Analytics: Revenue Curve + Category Distribution Bento Section -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-stretch">
<!-- Main Interactive Line / Area Chart: Daily Revenue (8 cols) -->
<div class="lg:col-span-8 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md mb-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">ssid_chart</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">منحنى الإيرادات والمبيعات اليومية</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">مقارنة مبيعات الوصفات الإلكترونية الإلزامية بالمبيعات الحرة مع تحديد فترات الذروة</p>
</div>
<!-- Legend -->
<div class="flex items-center gap-space-md font-label-sm text-label-sm">
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-primary"></span>
<span class="text-on-surface">وصفات طبية (e-Rx)</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-3 h-3 rounded-full bg-tertiary-fixed-dim"></span>
<span class="text-on-surface-variant">مبيعات حرة (OTC)</span>
</div>
<div class="flex items-center gap-1.5">
<span class="w-2.5 h-2.5 rounded-sm bg-primary/20"></span>
<span class="text-on-surface-variant">ذروة صرف</span>
</div>
</div>
</div>
<!-- SVG Revenue Visualization -->
<div class="w-full relative h-64 sm:h-72 mt-space-sm flex flex-col justify-end">
<!-- Peak Highlights Overlays -->
<div class="absolute inset-x-0 top-0 bottom-6 grid grid-cols-10 pointer-events-none">
<div class="col-start-4 col-span-2 bg-primary/5 rounded-lg flex items-start justify-center pt-2">
<span class="font-label-sm text-[10px] text-primary font-bold bg-surface-container-lowest px-1.5 py-0.5 rounded shadow-xs">ذروة منتصف الشهر</span>
</div>
<div class="col-start-9 col-span-2 bg-primary/5 rounded-lg flex items-start justify-center pt-2">
<span class="font-label-sm text-[10px] text-primary font-bold bg-surface-container-lowest px-1.5 py-0.5 rounded shadow-xs">عطلة نهاية الأسبوع</span>
</div>
</div>
<!-- SVG Chart Area with Gradient Fills and Multi-series Paths -->
<svg class="w-full h-full overflow-visible" preserveaspectratio="none" viewbox="0 0 800 240">
<defs>
<lineargradient id="primaryGradient" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#b91c1c" stop-opacity="0.22"></stop>
<stop offset="100%" stop-color="#b91c1c" stop-opacity="0.0"></stop>
</lineargradient>
<lineargradient id="otcGradient" x1="0" x2="0" y1="0" y2="1">
<stop offset="0%" stop-color="#8f6f6c" stop-opacity="0.15"></stop>
<stop offset="100%" stop-color="#8f6f6c" stop-opacity="0.0"></stop>
</lineargradient>
</defs>
<!-- Horizontal Background Guide Lines -->
<line stroke="#eeeeef" stroke-dasharray="3 3" x1="0" x2="800" y1="40" y2="40"></line>
<line stroke="#eeeeef" stroke-dasharray="3 3" x1="0" x2="800" y1="100" y2="100"></line>
<line stroke="#eeeeef" stroke-dasharray="3 3" x1="0" x2="800" y1="160" y2="160"></line>
<line stroke="#e2e2e3" x1="0" x2="800" y1="210" y2="210"></line>
<!-- OTC Path (Secondary) -->
<path d="M 0 170 Q 70 160 140 165 T 280 145 T 420 130 T 560 150 T 700 135 T 800 140 L 800 210 L 0 210 Z" fill="url(#otcGradient)"></path>
<path d="M 0 170 Q 70 160 140 165 T 280 145 T 420 130 T 560 150 T 700 135 T 800 140" fill="none" stroke="#8f6f6c" stroke-linecap="round" stroke-width="2"></path>
<!-- Prescription Path (Primary Hero) -->
<path d="M 0 140 Q 80 130 160 115 T 320 65 T 480 85 T 640 45 T 740 60 T 800 50 L 800 210 L 0 210 Z" fill="url(#primaryGradient)"></path>
<path d="M 0 140 Q 80 130 160 115 T 320 65 T 480 85 T 640 45 T 740 60 T 800 50" fill="none" stroke="#b91c1c" stroke-linecap="round" stroke-width="3.5"></path>
<!-- High Peak Data Indicators -->
<circle cx="320" cy="65" fill="#ffffff" r="5" stroke="#b91c1c" stroke-width="3"></circle>
<circle cx="640" cy="45" fill="#ffffff" r="5" stroke="#b91c1c" stroke-width="3"></circle>
</svg>
<!-- Chart X-Axis Labels -->
<div class="flex justify-between items-center text-on-surface-variant font-label-sm text-[11px] pt-space-xs mt-1">
<span>1 أكتوبر</span>
<span>5 أكتوبر</span>
<span>10 أكتوبر</span>
<span class="text-primary font-bold">15 أكتوبر (الذروة: 7,420 ج.م)</span>
<span>20 أكتوبر</span>
<span>25 أكتوبر</span>
<span class="text-primary font-bold">29 أكتوبر (عطلة: 6,890 ج.م)</span>
<span>31 أكتوبر</span>
</div>
</div>
<!-- Metric Footer Bar inside Chart Card -->
<div class="mt-space-md pt-space-md bg-surface-container-low/70 -mx-space-lg -mb-space-lg p-space-md rounded-b-2xl grid grid-cols-3 divide-x-reverse divide-x divide-outline-variant/30 text-center">
<div>
<div class="font-label-sm text-label-sm text-on-surface-variant">مبيعات الوصفات الإلكترونية</div>
<div class="font-headline-sm text-headline-sm text-primary font-bold">98,240 ج.م <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">(66.1%)</span></div>
</div>
<div>
<div class="font-label-sm text-label-sm text-on-surface-variant">مبيعات الأدوية والمكملات OTC</div>
<div class="font-headline-sm text-headline-sm text-on-surface font-bold">50,410 ج.م <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">(33.9%)</span></div>
</div>
<div>
<div class="font-label-sm text-label-sm text-on-surface-variant">أعلى يوم مبيعاً بالشهر</div>
<div class="font-headline-sm text-headline-sm text-emerald-700 font-bold">15 أكتوبر (7,420 ج.م)</div>
</div>
</div>
</div>
<!-- Category Breakdown Card: Therapeutic Categories (4 cols) -->
<div class="lg:col-span-4 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">توزيع المبيعات بالفئات العلاجية</h2>
<span class="material-symbols-outlined text-primary text-[20px]">pie_chart</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">نسب مساهمة المجموعات الدوائية في إجمالي دخل الفرع</p>
<!-- Radial Donut Gauge Visual using Pure Inline SVG -->
<div class="flex items-center justify-center my-space-md relative">
<svg class="w-44 h-44 -rotate-90" viewbox="0 0 120 120">
<!-- Background Circle -->
<circle cx="60" cy="60" fill="none" r="48" stroke="#eeeeef" stroke-width="14"></circle>
<!-- Chronic & Diabetes 38% -->
<circle cx="60" cy="60" fill="none" r="48" stroke="#93000b" stroke-dasharray="301.6" stroke-dashoffset="187" stroke-linecap="round" stroke-width="14"></circle>
<!-- Antibiotics 26% -->
<circle class="opacity-90" cx="60" cy="60" fill="none" r="48" stroke="#de2e2c" stroke-dasharray="301.6" stroke-dashoffset="223.2" stroke-linecap="round" stroke-width="14" style="transform-origin: center; transform: rotate(137deg);"></circle>
<!-- Vitamins 19% -->
<circle cx="60" cy="60" fill="none" r="48" stroke="#5b403d" stroke-dasharray="301.6" stroke-dashoffset="244.3" stroke-linecap="round" stroke-width="14" style="transform-origin: center; transform: rotate(230deg);"></circle>
<!-- GI 12% -->
<circle cx="60" cy="60" fill="none" r="48" stroke="#8f6f6c" stroke-dasharray="301.6" stroke-dashoffset="265.4" stroke-linecap="round" stroke-width="14" style="transform-origin: center; transform: rotate(298deg);"></circle>
</svg>
<!-- Center Donut Content -->
<div class="absolute inset-0 flex flex-col items-center justify-center text-center">
<span class="font-label-sm text-label-sm text-on-surface-variant">الفئة المتصدرة</span>
<span class="font-headline-sm text-headline-sm font-bold text-primary">المزمنة</span>
<span class="font-label-md text-label-md text-on-surface font-semibold">38%</span>
</div>
</div>
<!-- Category Progress Bars & Labels -->
<div class="flex flex-col gap-space-sm mt-space-sm">
<!-- 1. Chronic -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-2 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
<span>الأمراض المزمنة، القلب والسكري</span>
</span>
<span class="font-bold text-on-surface">38% <span class="text-on-surface-variant font-normal">(56,487 ج.م)</span></span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container">
<div class="h-1.5 rounded-full bg-primary" style="width: 38%"></div>
</div>
</div>
<!-- 2. Antibiotics & Painkillers -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-2 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-secondary-container"></span>
<span>المضادات الحيوية ومسكنات الألم</span>
</span>
<span class="font-bold text-on-surface">26% <span class="text-on-surface-variant font-normal">(38,649 ج.م)</span></span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container">
<div class="h-1.5 rounded-full bg-secondary-container" style="width: 26%"></div>
</div>
</div>
<!-- 3. Vitamins -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-2 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
<span>الفيتامينات والمكملات الغذائية</span>
</span>
<span class="font-bold text-on-surface">19% <span class="text-on-surface-variant font-normal">(28,243 ج.م)</span></span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container">
<div class="h-1.5 rounded-full bg-tertiary" style="width: 19%"></div>
</div>
</div>
<!-- 4. GI & Respiratory -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-2 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-outline"></span>
<span>أدوية الجهاز الهضمي والتنفسي</span>
</span>
<span class="font-bold text-on-surface">12% <span class="text-on-surface-variant font-normal">(17,838 ج.م)</span></span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container">
<div class="h-1.5 rounded-full bg-outline" style="width: 12%"></div>
</div>
</div>
<!-- 5. Care & First Aid -->
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between font-label-md text-label-md">
<span class="flex items-center gap-2 text-on-surface">
<span class="w-2.5 h-2.5 rounded-full bg-surface-dim"></span>
<span>مستلزمات العناية والإسعافات</span>
</span>
<span class="font-bold text-on-surface">5% <span class="text-on-surface-variant font-normal">(7,433 ج.م)</span></span>
</div>
<div class="w-full h-1.5 rounded-full bg-surface-container">
<div class="h-1.5 rounded-full bg-surface-dim" style="width: 5%"></div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- AI Inventory Recommendations & Predictive Alert Banner -->
<section class="bg-gradient-to-l from-primary/10 via-surface-container-lowest to-surface-container-lowest rounded-2xl p-space-md sm:p-space-lg shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-space-lg">
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-2xl bg-primary text-on-primary flex items-center justify-center shrink-0 shadow-sm">
<span class="material-symbols-outlined text-[26px]">psychology</span>
</div>
<div class="flex flex-col gap-1">
<div class="flex items-center gap-space-xs">
<span class="px-space-sm py-0.5 rounded-md bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-bold">توصية الذكاء الاصطناعي للمخزون</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">تحليل موسمي ومناخي</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">
            توقع زيادة الطلب على مضادات الحساسية والجيوب بنسبة 25% الأسبوع القادم
          </h3>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-2xl">
            بسبب تقلبات الطقس وتغير درجات الحرارة في منطقة المنصورة، تشير نماذج التنبؤ إلى سرعة استنفاد مخزون (كلاريتين، وبنادول كولد &amp; فلو). يُوصى بتغذية المخزون لضمان عدم انقطاع الدواء.
          </p>
</div>
</div>
<div class="flex items-center gap-space-sm shrink-0 w-full sm:w-auto">
<button class="w-full sm:w-auto px-space-lg py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-secondary-container transition-all flex items-center justify-center gap-2" type="button">
<span class="material-symbols-outlined text-[18px]">local_shipping</span>
<span>إرسال طلب توريد إلى المستودع المركزي</span>
</button>
</div>
</section>
<!-- Top-Selling & High-Margin Medications Analytical Table -->
<section class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">format_list_numbered_rtl</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">قائمة الأدوية الأكثر مبيعاً والأعلى ربحية</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">تحليل تفصيلي لمعدل دوران المخزون، نوع الصرف، وهوامش الربح للأصناف المعتمدة</p>
</div>
<!-- Filter Pill Chips -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-1 sm:pb-0">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm font-bold shrink-0" type="button">الكل (340 صنف)</button>
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm shrink-0" type="button">أدوية بوصفة إلزامية</button>
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm shrink-0" type="button">OTC ومسكنات</button>
<button class="px-space-md py-1.5 rounded-lg bg-surface-container-low text-on-surface-variant hover:text-on-surface font-label-sm text-label-sm shrink-0" type="button">قارب على النفاد</button>
</div>
</div>
<!-- Data Table Responsive Container -->
<div class="overflow-x-auto -mx-space-lg">
<table class="w-full text-right min-w-[840px] px-space-lg border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="py-space-md px-space-lg font-semibold rounded-r-xl">الدواء والصيغة العلاجية</th>
<th class="py-space-md px-space-md font-semibold">التصنيف الدوائي</th>
<th class="py-space-md px-space-md font-semibold">حجم المبيعات</th>
<th class="py-space-md px-space-md font-semibold">إجمالي الإيراد</th>
<th class="py-space-md px-space-md font-semibold">معدل الدوران</th>
<th class="py-space-md px-space-md font-semibold">حالة المخزون الحالي</th>
<th class="py-space-md px-space-lg font-semibold rounded-l-xl text-left">الإجراء الموصى به</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container">
<!-- Row 1: Panadol Extra -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">medication</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">بنادول إكسترا 500 ملغ</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Panadol Extra (Paracetamol 500mg + Caffeine)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                  مسكنات وحرارة (OTC)
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">412 علبة</span>
<span class="font-label-sm text-label-sm text-emerald-600 font-semibold">+18.5% نمو</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">5,150.00 ج.م</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">8.4x</span>
<div class="w-16 h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 85%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<div class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[16px]">warning</span>
<span>متاح 8 علب (قرب نفاد)</span>
</div>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="px-space-md py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-secondary-container transition-all" type="button">
                  طلب توريد عاجل
                </button>
</td>
</tr>
<!-- Row 2: Augmentin 1g -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-secondary-container text-[20px]">prescriptions</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">أوجمنتين 1 جم</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Augmentin 1g (Amoxicillin/Clavulanate)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-md bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm font-semibold">
                  مضاد حيوي مقيد (e-Rx)
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">285 علبة</span>
<span class="font-label-sm text-label-sm text-emerald-600 font-semibold">+6.2% نمو</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">16,530.00 ج.م</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">6.1x</span>
<div class="w-16 h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 65%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-emerald-50 text-emerald-700 font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>متاح 94 علبة (كافي)</span>
</span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-all" type="button">
                  سجل التتبع (الشراء الموحد)
                </button>
</td>
</tr>
<!-- Row 3: Vitamin D3 -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-tertiary text-[20px]">vaccines</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">فيتامين د3 50,000 وحدة</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Cholecalciferol 50,000 IU (12 كبسولة)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                  مكملات وعظام
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">198 علبة</span>
<span class="font-label-sm text-label-sm text-emerald-600 font-semibold">+11.0% نمو</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">12,672.00 ج.م</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">5.8x</span>
<div class="w-16 h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 58%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-emerald-50 text-emerald-700 font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>متاح 52 علبة (مستقر)</span>
</span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-all" type="button">
                  تفاصيل الصنف
                </button>
</td>
</tr>
<!-- Row 4: Omeprazole 20mg -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-outline text-[20px]">pill</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">أوميبرازول 20 ملغ</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Omeprazole 20mg (حموضة المعدة)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                  الجهاز الهضمي
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">164 علبة</span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-semibold">+3.1% مستقر</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">3,960.60 ج.م</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">4.2x</span>
<div class="w-16 h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 42%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-emerald-50 text-emerald-700 font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
<span>متاح 68 علبة</span>
</span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="px-space-md py-1.5 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-all" type="button">
                  تفاصيل الصنف
                </button>
</td>
</tr>
<!-- Row 5: Claritin 10mg -->
<tr class="hover:bg-surface-container-low/50 transition-colors">
<td class="py-space-md px-space-lg">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[20px]">air</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">كلاريتين 10 ملغ</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">Claritin (Loratadine 10mg - مضاد حساسية)</span>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-md bg-surface-container text-on-surface font-label-sm text-label-sm">
                  أدوية الحساسية
                </span>
</td>
<td class="py-space-md px-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">142 علبة</span>
<span class="font-label-sm text-label-sm text-emerald-600 font-semibold">+22.4% صعود متوقع</span>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="font-headline-sm text-[15px] font-bold text-on-surface">3,876.60 ج.م</span>
</td>
<td class="py-space-md px-space-md">
<div class="flex items-center gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">7.9x</span>
<div class="w-16 h-1.5 bg-surface-container rounded-full overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 79%"></div>
</div>
</div>
</td>
<td class="py-space-md px-space-md">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-lg bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[16px]">info</span>
<span>متاح 19 علبة (طلب تغذية)</span>
</span>
</td>
<td class="py-space-md px-space-lg text-left">
<button class="px-space-md py-1.5 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-secondary-container transition-all" type="button">
                  طلب توريد وقائي
                </button>
</td>
</tr>
</tbody>
</table>
</div>
</section>
<!-- Operational Efficiency & Clinical Pharmacy Team Section -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Pharmacists Performance (7 cols) -->
<div class="lg:col-span-7 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]">clinical_notes</span>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">أداء الصيادلة السريريين المناوبين</h2>
</div>
<span class="font-label-sm text-label-sm text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">اعتماد الهيئة الصحية</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">تقييم سرعة التدقيق الصيدلاني، التحقق من التفاعلات الدوائية (DDI)، ونسبة رضا المراجعين</p>
<div class="flex flex-col gap-space-md">
<!-- Pharmacist 1: Dr. Noura Al-Shammari -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-headline-sm">
                  ن
                </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">د. نورهان الشريف</span>
<span class="material-symbols-outlined text-emerald-600 text-[16px]">verified</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">صيدلي سريري معتمد (رقم التسجيل: 34-9081)</span>
</div>
</div>
<div class="flex items-center gap-space-lg w-full sm:w-auto justify-between sm:justify-end">
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-primary">940</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">وصفة مدققة ومصروفة</div>
</div>
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-emerald-700">100%</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">دقة فحص التداخلات</div>
</div>
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-on-surface">11.8 د</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">معدل التجهيز</div>
</div>
</div>
</div>
<!-- Pharmacist 2: Dr. Sultan Al-Harbi -->
<div class="bg-surface-container-low p-space-md rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-full bg-tertiary/10 text-tertiary flex items-center justify-center font-bold text-headline-sm">
                  س
                </div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-headline-sm text-[16px] text-on-surface font-bold">د. كريم حسن</span>
<span class="material-symbols-outlined text-emerald-600 text-[16px]">verified</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">صيدلي مسؤول الصرف وتتبع المخزون</span>
</div>
</div>
<div class="flex items-center gap-space-lg w-full sm:w-auto justify-between sm:justify-end">
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-on-surface">902</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">طلب منفذ ومُسلَّم</div>
</div>
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-emerald-700">99.7%</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">دقة الباركود هيئة الدواء المصرية</div>
</div>
<div class="text-center">
<div class="font-headline-sm text-[16px] font-bold text-primary">11.0 د</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">الأسرع تجهيزاً</div>
</div>
</div>
</div>
</div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>إجمالي ساعات المناوبة الطبية بالشهر: 720 ساعة تشغيل متواصلة</span>
<span class="text-emerald-700 font-semibold">صفر أخطاء دوائية حرجة مُسجلة</span>
</div>
</div>
<!-- Fulfillment Methods Breakdown (5 cols) -->
<div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-xs">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">طرق استلام وتنفيذ الطلبات</h2>
<span class="material-symbols-outlined text-primary text-[20px]">two_wheeler</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">مقارنة بين الاستلام المباشر والتوصيل السريع للمنازل</p>
<!-- Split Visual Presentation -->
<div class="flex flex-col gap-space-md mt-space-sm">
<!-- Self Pickup Card -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-on-surface font-headline-sm text-[16px] font-bold">
<span class="material-symbols-outlined text-primary text-[20px]">store</span>
<span>استلام ذاتي من فرع الصيدلية</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">62%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="bg-primary h-full rounded-full" style="width: 62%"></div>
</div>
<div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant mt-1">
<span>1,142 مراجع استلموا عبر الشباك الصيدلي</span>
<span class="text-on-surface font-medium">متوسط الانتظار: 3.2 دقيقة</span>
</div>
</div>
<!-- Home Delivery Card -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs text-on-surface font-headline-sm text-[16px] font-bold">
<span class="material-symbols-outlined text-secondary text-[20px]">local_shipping</span>
<span>توصيل منزلي مبرد عبر المناديب المعتمدين</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">38%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="bg-secondary h-full rounded-full" style="width: 38%"></div>
</div>
<div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant mt-1">
<span>700 طلب تم تسليمها بتبريد طبي معتمد</span>
<span class="text-on-surface font-medium">متوسط الوصول: 28 دقيقة</span>
</div>
</div>
</div>
</div>
<!-- Compliance & Thermal Assurance Note -->
<div class="mt-space-md p-space-sm bg-surface-container rounded-xl flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-emerald-600 text-[18px]">ac_unit</span>
<span>100% من أدوية التبريد الحساسة (2°-8° مئوية) تم نقلها بحقائب حرارية معتمدة.</span>
</div>
</div>
</section>
</div>
</div>
<script>
  // Simple micro-interaction for date buttons and export
  document.addEventListener('DOMContentLoaded', () => {
    const dateButtons = document.querySelectorAll('button:has-text("اليوم"), button:has-text("آخر 7 أيام"), button:has-text("هذا الشهر"), button:has-text("الربع السنوي")');
    // Export interaction
    const exportBtn = document.getElementById('exportMenuButton');
    if (exportBtn) {
      exportBtn.addEventListener('click', () => {
        const originalText = exportBtn.innerHTML;
        exportBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">refresh</span><span>جاري التحميل...</span>';
        setTimeout(() => {
          exportBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] text-emerald-600">check</span><span>تم التصدير</span>';
          setTimeout(() => {
            exportBtn.innerHTML = originalText;
          }, 2000);
        }, 1000);
      });
    }
  });
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-1px_12px_rgba(23,23,23,0.03)] py-space-lg"><div class="w-full px-gutter flex flex-col md:flex-row items-center justify-between gap-space-md text-center md:text-right"><div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm"><span class="material-symbols-outlined text-primary-container text-[20px]">verified_user</span><span>منصة دوائي - بوابة الصيدليات المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant"><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">الامتثال لمعايير هيئة الدواء المصرية هيئة الدواء المصرية</span><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">معايير الربط الأمني HL7</span></div></div></footer>
@endsection
