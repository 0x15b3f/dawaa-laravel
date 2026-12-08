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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><div class="flex items-center gap-space-sm"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></div><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="find-medicine" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><button aria-label="التنبيهات والإشعارات الطبية" class="relative p-space-sm rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"><span class="material-symbols-outlined block text-[24px]">notifications</span><span class="absolute top-1.5 left-1.5 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="flex items-center gap-space-sm p-1 pr-3 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">المريض</span><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/></div></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full pb-16">
<!-- Top Ambient Glow -->
<div class="relative w-full overflow-hidden">
<div class="absolute -top-24 right-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-1/2 left-10 w-72 h-72 bg-secondary-container/5 rounded-full blur-2xl pointer-events-none"></div>
<div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin pt-6">
<!-- Breadcrumbs & Step Indicator -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-space-md mb-8">
<div>
<nav aria-label="مسار التنقل" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-2">
<a class="hover:text-primary transition-colors" href="/patient/home">الرئيسية</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_left</span>
<a class="hover:text-primary transition-colors" href="/patient/search">البحث عن دواء</a>
<span class="material-symbols-outlined text-[16px] text-outline">chevron_left</span>
<span class="text-primary font-bold">إتمام الطلب والدفع</span>
</nav>
<div class="flex items-center gap-space-sm">
<span class="w-2.5 h-7 bg-primary-container rounded-full"></span>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold m-0">طلب الدواء وتأكيد الاستلام</h1>
</div>
</div>
<!-- Trust Badge -->
<div class="flex items-center gap-space-sm bg-surface-container-lowest shadow-sm rounded-xl px-4 py-2.5 self-start sm:self-auto">
<span class="material-symbols-outlined text-primary text-[24px]" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-bold leading-tight">معتمد من الهيئة العامة للغذاء والدواء</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">صيدليات نظامية ومرخصة 100%</span>
</div>
</div>
</div>
<!-- Main Layout Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Side (RTL: Right Col - Main Options) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
<!-- Section 1: Medicine Details -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg relative overflow-hidden transition-all duration-300">
<div class="flex items-center justify-between pb-space-md mb-space-md border-b-0">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">medication</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">بيانات الدواء الموصوف</h2>
<p class="font-label-sm text-label-sm text-on-surface-variant">مراجعة الجرعة والكمية المقررة طبياً</p>
</div>
</div>
<span class="px-3 py-1 bg-surface-container-high text-primary font-label-sm text-label-sm font-bold rounded-full">
                يتطلب وصفة طبية صالحة
              </span>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-lg">
<!-- Medicine Visual Box -->
<div class="relative w-full sm:w-44 h-40 rounded-xl bg-surface-container-low flex flex-col items-center justify-center p-4 text-center shrink-0 overflow-hidden group">
<div class="absolute -right-4 -bottom-4 w-24 h-24 bg-primary/5 rounded-full blur-xl"></div>
<div class="w-16 h-16 rounded-2xl bg-surface-container-lowest shadow-sm flex items-center justify-center text-primary-container mb-2 group-hover:scale-110 transition-transform duration-300">
<span class="material-symbols-outlined text-[36px]" style="font-variation-settings: 'FILL' 1;">pill</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant font-semibold">أقراص مغلفة عن طريق الفم</span>
<span class="font-label-sm text-[10px] text-primary font-bold mt-1 bg-primary/10 px-2 py-0.5 rounded">كود: AUG-1000</span>
</div>
<!-- Medicine Info & Specs -->
<div class="flex-1 w-full flex flex-col justify-between">
<div>
<div class="flex items-start justify-between gap-space-sm">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">أوجمنتين 1 جم (Augmentin 1g)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">أموكسيسيلين / حمض الكلافولانيك • مضاد حيوي واسع النطاق لعلاج العدوى البكتيرية</p>
</div>
</div>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-space-sm mt-4">
<div class="bg-surface-container-low p-2.5 rounded-xl">
<span class="block font-label-sm text-label-sm text-on-surface-variant">التركيز</span>
<span class="block font-label-lg text-label-lg text-on-surface font-bold">1000 مجم (1 جم)</span>
</div>
<div class="bg-surface-container-low p-2.5 rounded-xl">
<span class="block font-label-sm text-label-sm text-on-surface-variant">حجم العبوة</span>
<span class="block font-label-lg text-label-lg text-on-surface font-bold">شريطين (14 قرص)</span>
</div>
<div class="bg-surface-container-low p-2.5 rounded-xl col-span-2 sm:col-span-1">
<span class="block font-label-sm text-label-sm text-on-surface-variant">سعر العلبة</span>
<span class="block font-label-lg text-label-lg text-primary font-extrabold">58.00 <span class="text-[12px] font-normal">ج.م</span></span>
</div>
</div>
</div>
<!-- Quantity Controller -->
<div class="flex items-center justify-between mt-6 pt-4 bg-surface-container-lowest">
<div class="flex items-center gap-space-xs">
<span class="font-label-lg text-label-lg text-on-surface font-bold">الكمية المطلوبة:</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">(الحد الأقصى المسموح 4)</span>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-low rounded-xl p-1.5 shadow-inner">
<button aria-label="إنقاص الكمية" class="w-9 h-9 rounded-lg bg-surface-container-lowest text-on-surface hover:bg-surface-container-high hover:text-primary transition-all flex items-center justify-center font-bold text-lg shadow-sm disabled:opacity-40 disabled:cursor-not-allowed" id="btn-decrease" type="button">
<span class="material-symbols-outlined text-[20px]">remove</span>
</button>
<span class="font-headline-sm text-headline-sm text-on-surface font-black px-3 select-none" id="quantity-display">1</span>
<button aria-label="زيادة الكمية" class="w-9 h-9 rounded-lg bg-primary text-on-primary hover:bg-secondary-container transition-all flex items-center justify-center font-bold text-lg shadow-sm" id="btn-increase" type="button">
<span class="material-symbols-outlined text-[20px]">add</span>
</button>
</div>
</div>
</div>
</div>
</section>
<!-- Section 2: Pharmacy Details & Selection -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg transition-all duration-300">
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">local_pharmacy</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">الصيدلية المعتمدة لتجهيز الوصفة</h2>
<p class="font-label-sm text-label-sm text-on-surface-variant">تم اختيار الصيدلية الأقرب المتوفر لديها الدواء فوريّاً</p>
</div>
</div>
<!-- Pharmacy switch modal trigger -->
<button class="px-3.5 py-1.5 rounded-xl bg-surface-container-low text-primary font-label-md text-label-md font-bold hover:bg-surface-container-high transition-colors flex items-center gap-1" id="btn-open-pharmacy-modal" type="button">
<span class="material-symbols-outlined text-[18px]">swap_horiz</span>
<span>تغيير الصيدلية</span>
</button>
</div>
<!-- Active Pharmacy Card Display -->
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md" id="active-pharmacy-card">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-2xl bg-surface-container-lowest shadow-sm flex items-center justify-center text-primary-container shrink-0">
<span class="material-symbols-outlined text-[32px]">storefront</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold" id="pharmacy-name">صيدلية صيدلية الشفاء الحديثة - فرع المنصورة</span>
<span class="px-2 py-0.5 rounded-md bg-green-500/10 text-green-700 font-label-sm text-[11px] font-bold">متوفر فوراً</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1" id="pharmacy-address">
<span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                    شارع عمر لطفي - تقاطع الجمهورية، حي الجامعة، المنصورة
                  </p>
</div>
</div>
<div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-surface-container-highest">
<span class="font-label-sm text-label-sm text-on-surface-variant">المسافة المقدرة:</span>
<span class="font-label-lg text-label-lg text-on-surface font-extrabold flex items-center gap-1" id="pharmacy-distance">
<span class="material-symbols-outlined text-[16px] text-primary">near_me</span>
                  650 متر (3 دقائق)
                </span>
</div>
</div>
</section>
<!-- Section 3: Fulfillment Method -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg transition-all duration-300">
<div class="flex items-center gap-space-sm mb-space-md">
<div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">local_shipping</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">طريقة الاستلام</h2>
<p class="font-label-sm text-label-sm text-on-surface-variant">اختر استلام الدواء من الصيدلية بنفسك أو التوصيل الآمن إلى باب المنزل</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- Option 1: Pickup -->
<label class="cursor-pointer relative flex flex-col p-space-md rounded-xl bg-surface-container-low transition-all duration-200 hover:shadow-sm" id="label-pickup">
<input checked="" class="sr-only" id="radio-pickup" name="fulfillment_method" type="radio" value="pickup"/>
<div class="flex items-center justify-between mb-2">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">hail</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">استلام من الصيدلية</span>
</div>
<span class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center radio-indicator">
<span class="w-2.5 h-2.5 rounded-full bg-primary dot-indicator"></span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pr-10">جاهز للاستلام خلال 30 دقيقة بعد موافقة الصيدلي، بدون أي رسوم إضافية.</p>
<div class="mt-4 pt-2 border-t-0 flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">رسوم التوصيل:</span>
<span class="font-label-lg text-label-lg text-green-700 font-extrabold">مجاناً (0 ج.م)</span>
</div>
</label>
<!-- Option 2: Home Delivery -->
<label class="cursor-pointer relative flex flex-col p-space-md rounded-xl bg-surface-container-low transition-all duration-200 hover:shadow-sm opacity-80" id="label-delivery">
<input class="sr-only" id="radio-delivery" name="fulfillment_method" type="radio" value="delivery"/>
<div class="flex items-center justify-between mb-2">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">electric_moped</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">توصيل طبي للمنزل</span>
</div>
<span class="w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center radio-indicator">
<span class="w-2.5 h-2.5 rounded-full bg-primary dot-indicator hidden"></span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pr-10">نقل مبرد مطابق للمعايير الطبية يصلك خلال 45-60 دقيقة.</p>
<div class="mt-4 pt-2 border-t-0 flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">رسوم التوصيل:</span>
<span class="font-label-lg text-label-lg text-primary font-extrabold">+ 15.00 ج.م</span>
</div>
</label>
</div>
<!-- Delivery Address Form (Conditionally shown) -->
<div class="hidden mt-space-md pt-space-md bg-surface-container-low p-space-md rounded-xl space-y-space-md transition-all" id="delivery-address-container">
<div class="flex items-center gap-2 text-primary font-label-lg text-label-lg font-bold">
<span class="material-symbols-outlined text-[20px]">pin_drop</span>
<span>عنوان التوصيل السريع</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">اسم المستلم</label>
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" id="recipient-name" placeholder="الاسم الكامل" type="text" value="{{ auth()->user()->name }}"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">رقم الهاتف المحمول</label>
<input class="w-full h-12 px-4 text-right rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" dir="ltr" id="recipient-phone" placeholder="01XXXXXXXXX" type="tel" value="01012345678"/>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">العنوان التفصيلي</label>
<div class="relative">
<input class="w-full h-12 px-4 pl-10 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" id="recipient-address" placeholder="المدينة، الحي، اسم الشارع، رقم المبنى" type="text" value="المنصورة، حي النور - شارع النيل، مبنى 42، شقة 5"/>
<button class="absolute left-2.5 top-1/2 -translate-y-1/2 text-primary hover:text-secondary p-1" title="تحديد موقعي الحالي" type="button">
<span class="material-symbols-outlined text-[22px]">my_location</span>
</button>
</div>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">ملاحظات تسليم الدواء (اختياري)</label>
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" id="recipient-notes" placeholder="مثال: يرجى الاتصال عند الوصول، أو ترك الطلب لدى الاستقبال" type="text"/>
</div>
</div>
</section>
<!-- Section 4: Payment Method -->
<section class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg transition-all duration-300">
<div class="flex items-center gap-space-sm mb-space-md">
<div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">payments</span>
</div>
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">طريقة الدفع</h2>
<p class="font-label-sm text-label-sm text-on-surface-variant">طرق دفع آمنة ومشفرة وفق أعلى معايير الحماية</p>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- Payment Option 1: Cash / POS on pickup -->
<label class="cursor-pointer relative flex flex-col p-space-md rounded-xl bg-surface-container-low transition-all duration-200 hover:shadow-sm" id="label-pay-cash">
<input checked="" class="sr-only" id="radio-pay-cash" name="payment_method" type="radio" value="cash"/>
<div class="flex items-center justify-between mb-2">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">point_of_sale</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">الدفع عند الاستلام</span>
</div>
<span class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center pay-indicator">
<span class="w-2.5 h-2.5 rounded-full bg-primary pay-dot"></span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pr-10">ادفع نقداً أو عبر جهاز نقاط البيع (مدى / بطاقة) عند تسلم الدواء من الصيدلية أو مندوب التوصيل.</p>
</label>
<!-- Payment Option 2: Electronic / Online Card -->
<label class="cursor-pointer relative flex flex-col p-space-md rounded-xl bg-surface-container-low transition-all duration-200 hover:shadow-sm opacity-80" id="label-pay-online">
<input class="sr-only" id="radio-pay-online" name="payment_method" type="radio" value="online"/>
<div class="flex items-center justify-between mb-2">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-surface-container-lowest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">credit_card</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">دفع إلكتروني فوري</span>
</div>
<span class="w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center pay-indicator">
<span class="w-2.5 h-2.5 rounded-full bg-primary pay-dot hidden"></span>
</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant pr-10">مدى، فيزا، ماستركارد، أو Apple Pay مع تأكيد فوري ومعتمد.</p>
</label>
</div>
<!-- Electronic Card Simulation Box -->
<div class="hidden mt-space-md pt-space-md bg-surface-container-low p-space-md rounded-xl space-y-space-md transition-all" id="online-payment-container">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2 text-primary font-label-lg text-label-lg font-bold">
<span class="material-symbols-outlined text-[20px]">lock</span>
<span>بوابة الدفع الآمن (محاكاة ة)</span>
</div>
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 bg-surface-container-lowest rounded text-[11px] font-bold text-on-surface">مدى</span>
<span class="px-2 py-0.5 bg-surface-container-lowest rounded text-[11px] font-bold text-on-surface">Visa</span>
<span class="px-2 py-0.5 bg-surface-container-lowest rounded text-[11px] font-bold text-on-surface">MasterCard</span>
</div>
</div>
<!-- Notice Badge -->
<div class="bg-surface-container-highest/60 p-3 rounded-xl flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-primary text-[20px]">info</span>
<span>هذه الشاشة مخصصة للعرض وتجربة المستخدم فقط. لن يتم خصم مبالغ مالية فعلية من حسابك.</span>
</div>
<div class="space-y-space-sm">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">اسم حامل البطاقة (كما هو مدوّن)</label>
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md uppercase focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" placeholder="FULL NAME" type="text" value="AHMED A ALQAHTANI"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">رقم البطاقة</label>
<div class="relative">
<input class="w-full h-12 px-4 rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md tracking-widest focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" dir="ltr" placeholder="0000 0000 0000 0000" type="text" value="4125 •••• •••• 9821"/>
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-primary font-bold text-xs bg-primary/10 px-2 py-1 rounded">MADA</span>
</div>
</div>
<div class="grid grid-cols-2 gap-space-md">
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">تاريخ الانتهاء</label>
<input class="w-full h-12 px-4 text-center rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" dir="ltr" placeholder="MM/YY" type="text" value="09/27"/>
</div>
<div>
<label class="block font-label-md text-label-md text-on-surface font-bold mb-1">رمز الأمان (CVV)</label>
<input class="w-full h-12 px-4 text-center rounded-xl bg-surface-container-lowest text-on-surface font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary/20 shadow-sm" dir="ltr" maxlength="4" placeholder="•••" type="password" value="842"/>
</div>
</div>
</div>
</div>
</section>
</div>
<!-- Right Side (RTL: Left Col - Sticky Order Summary & Action) -->
<div class="lg:col-span-4 lg:sticky lg:top-24 flex flex-col gap-space-md">
<!-- Summary Card -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg relative overflow-hidden">
<div class="flex items-center justify-between pb-space-sm mb-space-md border-b-0">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">ملخص الفاتورة الطبية</h3>
<span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
</div>
<!-- Items mini-list -->
<div class="bg-surface-container-low rounded-xl p-3 mb-space-md space-y-2">
<div class="flex items-center justify-between text-body-sm font-body-sm">
<span class="text-on-surface font-bold">أوجمنتين 1 جم (× <span id="summary-qty">1</span>)</span>
<span class="text-on-surface font-bold" id="summary-med-subtotal">58.00 ج.م</span>
</div>
<div class="flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant">
<span>الصيدلية المعالجة:</span>
<span class="font-semibold text-on-surface" id="summary-pharmacy-label">صيدلية صيدلية الشفاء</span>
</div>
<div class="flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant">
<span>طريقة الاستلام:</span>
<span class="font-semibold text-on-surface" id="summary-fulfillment-label">استلام من الصيدلية</span>
</div>
</div>
<!-- Financial Calculation Rows -->
<div class="space-y-space-sm text-body-md font-body-md">
<div class="flex justify-between items-center text-on-surface-variant">
<span>سعر الدواء الأساسي</span>
<span class="font-bold text-on-surface" id="calc-subtotal">58.00 ج.م</span>
</div>
<div class="flex justify-between items-center text-on-surface-variant">
<span class="flex items-center gap-1">
<span>رسوم التوصيل</span>
<span class="text-[10px] bg-green-500/10 text-green-700 px-1.5 py-0.2 rounded font-bold" id="delivery-tag">مجاناً</span>
</span>
<span class="font-bold text-on-surface" id="calc-delivery">0.00 ج.م</span>
</div>
<div class="flex justify-between items-center text-on-surface-variant">
<span class="flex items-center gap-1">
<span>ضريبة القيمة المضافة (15%)</span>
<span class="material-symbols-outlined text-[14px] text-outline" title="شاملة الضريبة المحددة نظاماً">help</span>
</span>
<span class="font-bold text-on-surface" id="calc-tax">8.70 ج.م</span>
</div>
<!-- Grand Total -->
<div class="pt-space-md mt-space-md bg-surface-container-low -mx-space-md lg:-mx-space-lg px-space-md lg:px-space-lg rounded-xl">
<div class="flex justify-between items-baseline mb-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold">المبلغ الإجمالي</span>
<div class="text-left">
<span class="font-headline-lg text-headline-lg text-primary font-black leading-none" id="calc-grand-total">66.70</span>
<span class="font-label-lg text-label-lg text-primary font-bold mr-1">ج.م</span>
</div>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant pb-3">السعر شامل كافة الرسوم والضريبة المستحقة</p>
</div>
</div>
<!-- Prescription Warning -->
<div class="mt-space-md p-3 rounded-xl bg-primary/5 flex items-start gap-2.5">
<span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">verified</span>
<p class="font-label-sm text-label-sm text-on-surface-variant leading-relaxed">
                سيقوم صيدلي مرخص بمطابقة بيانات هذا الطلب مع سجلك الطبي في نظام "" قبل تسليم الجرعة لضمان سلامتك الدوائية.
              </p>
</div>
<!-- Submit Button -->
<button class="w-full mt-space-md py-3.5 px-space-md rounded-xl bg-primary text-on-primary hover:bg-secondary-container active:scale-[0.98] transition-all duration-200 font-headline-sm text-headline-sm font-bold flex items-center justify-center gap-space-sm shadow-md" id="btn-submit-order" type="button">
<span class="material-symbols-outlined text-[24px]">check_circle</span>
<span>تأكيد وإرسال الطلب للصيدلية</span>
</button>
<!-- Guarantees Row -->
<div class="mt-4 flex items-center justify-center gap-4 text-outline font-label-sm text-label-sm">
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">lock</span>
<span>بيانات محمية</span>
</div>
<span>•</span>
<div class="flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">health_and_safety</span>
<span>تخزين آمن للأدوية</span>
</div>
</div>
</div>
<!-- Doctor Contact Card -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-on-surface-variant shrink-0">
<span class="material-symbols-outlined text-[26px]">support_agent</span>
</div>
<div class="flex-1">
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">هل لديك استفسار عن دوائك؟</h4>
<p class="font-label-sm text-label-sm text-on-surface-variant">صيادلة منصة دوائي متاحون للمساعدة الآن</p>
</div>
<button class="px-3 py-1.5 rounded-lg bg-surface-container-high hover:bg-surface-container text-on-surface font-label-sm text-label-sm font-bold transition-colors" type="button">
              محادثة
            </button>
</div>
</div>
</div>
</div>
</div>
<!-- Modal 1: Pharmacy Selector Simulation -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300" id="modal-pharmacy-selector">
<div class="bg-surface-container-lowest w-full max-w-lg rounded-2xl shadow-xl overflow-hidden transform scale-95 transition-transform duration-300">
<div class="p-space-md lg:p-space-lg flex items-center justify-between bg-surface-container-low">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[24px]">store</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">اختيار صيدلية بديلة</h3>
</div>
<button class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface flex items-center justify-center hover:bg-surface-container transition-colors" id="btn-close-pharmacy-modal" type="button">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
<div class="p-space-md lg:p-space-lg max-h-[614px] overflow-y-auto space-y-space-sm">
<!-- Pharmacy 1 (Current) -->
<div class="pharmacy-option-item p-space-md rounded-xl bg-surface-container-low hover:bg-surface-container cursor-pointer transition-all flex items-center justify-between" data-address="شارع عمر لطفي - تقاطع الجمهورية، حي الجامعة، المنصورة" data-distance="650 متر (3 دقائق)" data-name="صيدلية صيدلية الشفاء الحديثة - فرع المنصورة">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
<span class="material-symbols-outlined">local_pharmacy</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-on-surface font-bold">صيدلية صيدلية الشفاء - عمر لطفي</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">شارع عمر لطفي (650 متر)</p>
</div>
</div>
<span class="px-2.5 py-1 rounded bg-primary text-on-primary font-label-sm text-label-sm font-bold">المختارة</span>
</div>
<!-- Pharmacy 2 -->
<div class="pharmacy-option-item p-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container cursor-pointer transition-all flex items-center justify-between" data-address="شارع قناة السويس، مقابل برج الأحمدية، النيل، المنصورة" data-distance="1.2 كم (7 دقائق)" data-name="صيدلية الدواء - فرع شارع قناة السويس">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined">local_pharmacy</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-on-surface font-bold">صيدلية الدواء - قناة السويس</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">حي النيل (1.2 كم)</p>
</div>
</div>
<span class="px-2.5 py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm font-bold">اختيار</span>
</div>
<!-- Pharmacy 3 -->
<div class="pharmacy-option-item p-space-md rounded-xl bg-surface-container-lowest hover:bg-surface-container cursor-pointer transition-all flex items-center justify-between" data-address="شارع عمر لطفي، مول المنصورة - بوابة 3، المنصورة" data-distance="1.8 كم (9 دقائق)" data-name="صيدليات النيل - مول المنصورة">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-high text-on-surface-variant flex items-center justify-center">
<span class="material-symbols-outlined">local_pharmacy</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-on-surface font-bold">صيدليات النيل - مول المنصورة</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">توريل الشمالي (1.8 كم)</p>
</div>
</div>
<span class="px-2.5 py-1 rounded bg-surface-container text-on-surface font-label-sm text-label-sm font-bold">اختيار</span>
</div>
</div>
</div>
</div>
<!-- Modal 2: Success Confirmation Dialog -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/50 backdrop-blur-md hidden opacity-0 transition-opacity duration-300" id="modal-success-order">
<div class="bg-surface-container-lowest w-full max-w-md rounded-3xl shadow-2xl p-space-lg text-center transform scale-95 transition-transform duration-300 relative overflow-hidden">
<!-- Glow background -->
<div class="absolute -top-12 -left-12 w-40 h-40 bg-green-500/10 rounded-full blur-2xl"></div>
<div class="absolute -bottom-12 -right-12 w-40 h-40 bg-primary/10 rounded-full blur-2xl"></div>
<!-- Animated Icon Container -->
<div class="relative mx-auto w-20 h-20 rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-space-md shadow-inner">
<span class="material-symbols-outlined text-[48px] animate-pulse" style="font-variation-settings: 'FILL' 1;">check_circle</span>
</div>
<span class="inline-block px-3 py-1 rounded-full bg-green-50 text-green-700 font-label-sm text-label-sm font-extrabold mb-2">
        تم تأكيد الطلب بنجاح
      </span>
<h3 class="font-headline-lg text-headline-lg text-on-surface font-black mb-2">
        تم إرسال طلبك إلى الصيدلية!
      </h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-space-md">
        طلبك رقم <span class="font-bold text-primary font-mono text-base" id="success-order-id">#ORD-2025-7841</span> قيد المراجعة الفورية من قبل الصيدلي المسؤول لتجهيز الدواء وفق المعايير الطبية.
      </p>
<!-- Order Recap Box -->
<div class="bg-surface-container-low p-space-md rounded-2xl text-right mb-space-lg space-y-2">
<div class="flex justify-between items-center text-label-md font-label-md">
<span class="text-on-surface-variant">الصيدلية المختارة:</span>
<span class="text-on-surface font-bold" id="modal-success-pharmacy">صيدلية صيدلية الشفاء الحديثة</span>
</div>
<div class="flex justify-between items-center text-label-md font-label-md">
<span class="text-on-surface-variant">طريقة الاستلام:</span>
<span class="text-on-surface font-bold" id="modal-success-fulfillment">استلام من الصيدلية</span>
</div>
<div class="flex justify-between items-center text-label-md font-label-md">
<span class="text-on-surface-variant">إجمالي الفاتورة:</span>
<span class="text-primary font-black" id="modal-success-total">66.70 ج.م</span>
</div>
<div class="flex justify-between items-center text-label-md font-label-md pt-2 border-t-0">
<span class="text-on-surface-variant">حالة الطلب:</span>
<span class="text-amber-700 bg-amber-100/70 px-2 py-0.5 rounded font-bold">قيد المراجعة والتجهيز</span>
</div>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row items-center gap-space-sm">
<button class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold hover:bg-secondary-container transition-colors shadow-sm" id="btn-goto-orders" type="button">
          متابعة الطلب في طلباتي
        </button>
<button class="w-full py-3 rounded-xl bg-surface-container-low text-on-surface font-label-lg text-label-lg font-bold hover:bg-surface-container-high transition-colors" id="btn-back-home" type="button">
          العودة للرئيسية
        </button>
</div>
</div>
</div>
</div>
<script>
  (function initCheckout() {
    // Pricing configuration
    const UNIT_PRICE = 58.00;
    const DELIVERY_FEE = 15.00;
    const TAX_RATE = 0.15;

    let state = {
      quantity: 1,
      maxQuantity: 4,
      fulfillment: 'pickup', // 'pickup' | 'delivery'
      payment: 'cash',       // 'cash' | 'online'
      pharmacyName: 'صيدلية صيدلية الشفاء الحديثة - فرع المنصورة',
      pharmacyAddress: 'شارع عمر لطفي - تقاطع الجمهورية، حي الجامعة، المنصورة',
      pharmacyDistance: '650 متر (3 دقائق)'
    };

    // DOM Elements
    const qtyDisplay = document.getElementById('quantity-display');
    const btnDecrease = document.getElementById('btn-decrease');
    const btnIncrease = document.getElementById('btn-increase');

    const radioPickup = document.getElementById('radio-pickup');
    const radioDelivery = document.getElementById('radio-delivery');
    const labelPickup = document.getElementById('label-pickup');
    const labelDelivery = document.getElementById('label-delivery');
    const deliveryAddressContainer = document.getElementById('delivery-address-container');

    const radioPayCash = document.getElementById('radio-pay-cash');
    const radioPayOnline = document.getElementById('radio-pay-online');
    const labelPayCash = document.getElementById('label-pay-cash');
    const labelPayOnline = document.getElementById('label-pay-online');
    const onlinePaymentContainer = document.getElementById('online-payment-container');

    // Summary calculation elements
    const summaryQty = document.getElementById('summary-qty');
    const summaryMedSubtotal = document.getElementById('summary-med-subtotal');
    const summaryFulfillmentLabel = document.getElementById('summary-fulfillment-label');
    const summaryPharmacyLabel = document.getElementById('summary-pharmacy-label');
    const calcSubtotal = document.getElementById('calc-subtotal');
    const calcDelivery = document.getElementById('calc-delivery');
    const deliveryTag = document.getElementById('delivery-tag');
    const calcTax = document.getElementById('calc-tax');
    const calcGrandTotal = document.getElementById('calc-grand-total');

    // Modals
    const pharmacyModal = document.getElementById('modal-pharmacy-selector');
    const btnOpenPharmacyModal = document.getElementById('btn-open-pharmacy-modal');
    const btnClosePharmacyModal = document.getElementById('btn-close-pharmacy-modal');
    const pharmacyItems = document.querySelectorAll('.pharmacy-option-item');

    const successModal = document.getElementById('modal-success-order');
    const btnSubmitOrder = document.getElementById('btn-submit-order');
    const btnGotoOrders = document.getElementById('btn-goto-orders');
    const btnBackHome = document.getElementById('btn-back-home');

    function updateCalculations() {
      const medSubtotal = state.quantity * UNIT_PRICE;
      const deliveryCost = state.fulfillment === 'delivery' ? DELIVERY_FEE : 0.00;
      const taxableAmount = medSubtotal + deliveryCost;
      const taxAmount = taxableAmount * TAX_RATE;
      const totalAmount = taxableAmount + taxAmount;

      // Update medicine & summary qty
      qtyDisplay.textContent = state.quantity;
      summaryQty.textContent = state.quantity;
      btnDecrease.disabled = (state.quantity <= 1);
      btnIncrease.disabled = (state.quantity >= state.maxQuantity);

      // Financial display updates
      summaryMedSubtotal.textContent = medSubtotal.toFixed(2) + ' ج.م';
      calcSubtotal.textContent = medSubtotal.toFixed(2) + ' ج.م';

      if (deliveryCost > 0) {
        calcDelivery.textContent = deliveryCost.toFixed(2) + ' ج.م';
        deliveryTag.className = 'text-[10px] bg-primary/10 text-primary px-1.5 py-0.2 rounded font-bold';
        deliveryTag.textContent = '+15.00 ج.م';
        summaryFulfillmentLabel.textContent = 'توصيل للمنزل';
      } else {
        calcDelivery.textContent = '0.00 ج.م';
        deliveryTag.className = 'text-[10px] bg-green-500/10 text-green-700 px-1.5 py-0.2 rounded font-bold';
        deliveryTag.textContent = 'مجاناً';
        summaryFulfillmentLabel.textContent = 'استلام من الصيدلية';
      }

      calcTax.textContent = taxAmount.toFixed(2) + ' ج.م';
      calcGrandTotal.textContent = totalAmount.toFixed(2);
    }

    // Quantity events
    btnIncrease.addEventListener('click', () => {
      if (state.quantity < state.maxQuantity) {
        state.quantity++;
        updateCalculations();
      }
    });

    btnDecrease.addEventListener('click', () => {
      if (state.quantity > 1) {
        state.quantity--;
        updateCalculations();
      }
    });

    // Fulfillment toggles
    function setFulfillment(method) {
      state.fulfillment = method;
      const pickupDot = labelPickup.querySelector('.dot-indicator');
      const pickupRadioRing = labelPickup.querySelector('.radio-indicator');
      const deliveryDot = labelDelivery.querySelector('.dot-indicator');
      const deliveryRadioRing = labelDelivery.querySelector('.radio-indicator');

      if (method === 'pickup') {
        labelPickup.classList.remove('opacity-80');
        labelDelivery.classList.add('opacity-80');
        pickupDot.classList.remove('hidden');
        pickupRadioRing.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center radio-indicator';
        deliveryDot.classList.add('hidden');
        deliveryRadioRing.className = 'w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center radio-indicator';
        deliveryAddressContainer.classList.add('hidden');
      } else {
        labelDelivery.classList.remove('opacity-80');
        labelPickup.classList.add('opacity-80');
        deliveryDot.classList.remove('hidden');
        deliveryRadioRing.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center radio-indicator';
        pickupDot.classList.add('hidden');
        pickupRadioRing.className = 'w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center radio-indicator';
        deliveryAddressContainer.classList.remove('hidden');
      }
      updateCalculations();
    }

    radioPickup.addEventListener('change', () => setFulfillment('pickup'));
    radioDelivery.addEventListener('change', () => setFulfillment('delivery'));

    // Payment toggles
    function setPayment(method) {
      state.payment = method;
      const cashDot = labelPayCash.querySelector('.pay-dot');
      const cashRing = labelPayCash.querySelector('.pay-indicator');
      const onlineDot = labelPayOnline.querySelector('.pay-dot');
      const onlineRing = labelPayOnline.querySelector('.pay-indicator');

      if (method === 'cash') {
        labelPayCash.classList.remove('opacity-80');
        labelPayOnline.classList.add('opacity-80');
        cashDot.classList.remove('hidden');
        cashRing.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center pay-indicator';
        onlineDot.classList.add('hidden');
        onlineRing.className = 'w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center pay-indicator';
        onlinePaymentContainer.classList.add('hidden');
      } else {
        labelPayOnline.classList.remove('opacity-80');
        labelPayCash.classList.add('opacity-80');
        onlineDot.classList.remove('hidden');
        onlineRing.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center pay-indicator';
        cashDot.classList.add('hidden');
        cashRing.className = 'w-5 h-5 rounded-full border-2 border-outline flex items-center justify-center pay-indicator';
        onlinePaymentContainer.classList.remove('hidden');
      }
    }

    radioPayCash.addEventListener('change', () => setPayment('cash'));
    radioPayOnline.addEventListener('change', () => setPayment('online'));

    // Pharmacy modal controls
    function openModal(el) {
      el.classList.remove('hidden');
      requestAnimationFrame(() => {
        el.classList.remove('opacity-0');
        el.firstElementChild.classList.remove('scale-95');
      });
    }

    function closeModal(el) {
      el.classList.add('opacity-0');
      el.firstElementChild.classList.add('scale-95');
      setTimeout(() => {
        el.classList.add('hidden');
      }, 300);
    }

    btnOpenPharmacyModal.addEventListener('click', () => openModal(pharmacyModal));
    btnClosePharmacyModal.addEventListener('click', () => closeModal(pharmacyModal));

    pharmacyItems.forEach(item => {
      item.addEventListener('click', () => {
        const name = item.getAttribute('data-name');
        const address = item.getAttribute('data-address');
        const distance = item.getAttribute('data-distance');

        state.pharmacyName = name;
        state.pharmacyAddress = address;
        state.pharmacyDistance = distance;

        document.getElementById('pharmacy-name').textContent = name;
        document.getElementById('pharmacy-address').textContent = address;
        document.getElementById('pharmacy-distance').innerHTML = '<span class="material-symbols-outlined text-[16px] text-primary">near_me</span> ' + distance;
        summaryPharmacyLabel.textContent = name.split('-')[0].trim();

        closeModal(pharmacyModal);
      });
    });

    // Submit Order & Success Modal
    btnSubmitOrder.addEventListener('click', () => {
      // populate success modal details
      document.getElementById('modal-success-pharmacy').textContent = state.pharmacyName.split('-')[0].trim();
      document.getElementById('modal-success-fulfillment').textContent = state.fulfillment === 'delivery' ? 'توصيل للمنزل' : 'استلام من الصيدلية';
      document.getElementById('modal-success-total').textContent = calcGrandTotal.textContent + ' ج.م';

      openModal(successModal);
    });

    btnGotoOrders.addEventListener('click', () => {
      const ordersLink = document.querySelector('nav a[data-path="my-orders"]');
      if (ordersLink) {
        ordersLink.click();
      } else {
        closeModal(successModal);
      }
    });

    btnBackHome.addEventListener('click', () => {
      const homeLink = document.querySelector('nav a[data-path="home"]');
      if (homeLink) {
        homeLink.click();
      } else {
        closeModal(successModal);
      }
    });

    // Close modals on clicking background overlay
    [pharmacyModal, successModal].forEach(modal => {
      modal.addEventListener('click', (e) => {
        if (e.target === modal) {
          closeModal(modal);
        }
      });
    });

    // Initialize initial values
    updateCalculations();
  })();
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary font-bold">دوائي</span><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
