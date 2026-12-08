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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><div class="flex items-center gap-space-sm"><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></div><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="find-medicine" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><button aria-label="التنبيهات والإشعارات الطبية" class="relative p-space-sm rounded-full text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-colors"><span class="material-symbols-outlined block text-[24px]">notifications</span><span class="absolute top-1.5 left-1.5 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="flex items-center gap-space-sm p-1 pr-3 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">المريض</span><img alt="Profile" class="w-8 h-8 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/></div></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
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
<img alt="شعار دوائي" class="w-full h-full object-contain filter drop-shadow-sm" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/>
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
<section class="space-y-space-lg">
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
<span class="font-label-sm text-label-sm text-on-surface-variant px-space-sm py-1 bg-surface-container rounded-lg">تحديد </span>
</div>
</div>
<!-- Pharmacy Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<!-- Pharmacy Card 1 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-space-md relative overflow-hidden group">
<div class="space-y-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div>
<span class="px-space-sm py-0.5 bg-emerald-50 text-emerald-800 font-label-sm text-label-sm rounded-md font-semibold inline-block mb-1.5">متاحة الآن</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">صيدلية صيدلية الشفاء الحديثة</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-amber-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface font-bold">4.9</span>
</div>
</div>
<!-- Pharmacy Visual Context -->
<div class="w-full h-36 rounded-xl overflow-hidden bg-surface-container-low relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Modern upscale pharmacy interior with clean white shelves, organized prescription medicine bottles, soft clinical lighting, and high-tech consultation desk with warm minimal aesthetics." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCxqowc2Y2_e20NufYfeYk_q8EcgoxvrEs9v0xsFTXYVqfqL3HnUtl5KN4Qa766vLP8_v8V908S5oZ6v5lwEZYQxK50u44a8QaNHqCN6JdUquOtDMg8fDojOZn_JvkP0nvTDGN5dj1cdmk0hAKHs-ccHyFguJoYSF_u8DOy4wnRVABFVAPtqjd_wzOthkL_owxywTtP2Wei2Q7o94QPgaGwnHLZGOuxe9MBGeLCZnV"/>
<div class="absolute bottom-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm px-2.5 py-1 rounded-lg flex items-center gap-1 font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">distance</span>
<span>650 متر (5 دقائق)</span>
</div>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">location_on</span>
<span class="truncate">شارع عمر لطفي، حي توريل</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">call</span>
<span class="font-mono text-body-sm" dir="ltr">050-235-6789</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">moped</span>
<span>توصيل سريع واستلام شخصي متوفر</span>
</div>
</div>
</div>
<button class="w-full py-3 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer group-hover:bg-primary-container group-hover:text-on-primary" onclick="window.orderFromPharmacy('صيدلية صيدلية الشفاء الحديثة')" type="button">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
<span>طلب دواء من هذه الصيدلية</span>
</button>
</div>
<!-- Pharmacy Card 2 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-space-md relative overflow-hidden group">
<div class="space-y-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div>
<span class="px-space-sm py-0.5 bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm rounded-md font-semibold inline-block mb-1.5">مفتوحة 24 ساعة</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">صيدلية الدواء المتميزة</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-amber-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface font-bold">4.8</span>
</div>
</div>
<!-- Pharmacy Visual Context -->
<div class="w-full h-36 rounded-xl overflow-hidden bg-surface-container-low relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Contemporary pharmaceutical store dispenegpy counter with a pharmacist in a white coat organizing medication boxes, bright luminous interior, tidy glass shelves." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAAmOHwMhhjHTi5tyJdc8HiXSNAeThS7hmEXSZSTASP5pfzOkneO2xzHeVGKyj9xQkoQzgWECRnUevIotg1sBgaWlDVAlgSbqZLVPJUQinHh6zARtWhaoyGj2KHT3-DqzJwlKxpWgQVnwRmB4WYQrtvRoVYer5T-Hcf1kUDsmHRmBqJpAOMVnMPGkhvpTsWogNDDipU1K8rwOpTWHZzPZbwcY_gv24zzxVkU_dLueHE"/>
<div class="absolute bottom-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm px-2.5 py-1 rounded-lg flex items-center gap-1 font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">distance</span>
<span>1.2 كم (9 دقائق)</span>
</div>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">location_on</span>
<span class="truncate">شارع 23 يوليو، حي السلام</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">call</span>
<span class="font-mono text-body-sm" dir="ltr">050-233-4455</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">schedule</span>
<span>خدمة ليلية مستمرة بدون انقطاع</span>
</div>
</div>
</div>
<button class="w-full py-3 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer group-hover:bg-primary-container group-hover:text-on-primary" onclick="window.orderFromPharmacy('صيدلية الدواء المتميزة')" type="button">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
<span>طلب دواء من هذه الصيدلية</span>
</button>
</div>
<!-- Pharmacy Card 3 -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between space-y-space-md relative overflow-hidden group">
<div class="space-y-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div>
<span class="px-space-sm py-0.5 bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm rounded-md font-semibold inline-block mb-1.5">أدوية تخصصية</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">صيدلية زهرة النيل</h3>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-2 py-1 rounded-lg">
<span class="material-symbols-outlined text-amber-500 text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>
<span class="font-label-md text-label-md text-on-surface font-bold">4.7</span>
</div>
</div>
<!-- Pharmacy Visual Context -->
<div class="w-full h-36 rounded-xl overflow-hidden bg-surface-container-low relative">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" data-alt="Sleek boutique medical center dispenegpy with pristine glass counters, refrigerated medicine storage unit, tranquil ambient daylight, and organized pharmaceutical care products." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrXgChcolminjgc-kOyJyJqMLuYnX7N4DdFzgqWSSTP6IkLfX-q4xX8v_I8k62du2eA6X4c7FXXsZAVJkJGueLUf3UY3nTYxOnDaCXFxqnUYVwifim2o3CiNICaTYqjsoZR-zJbnSLYoUBGtxrGSf3t1lSEJgHf9eGO4emSdraLGdZNn57ds42hlwnLIepqf7WO3msh_4GZd93P0f2STaTtel6jsR0k06V6Bz2iVa_"/>
<div class="absolute bottom-2 right-2 bg-surface-container-lowest/90 backdrop-blur-sm px-2.5 py-1 rounded-lg flex items-center gap-1 font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">distance</span>
<span>1.8 كم (14 دقيقة)</span>
</div>
</div>
<div class="space-y-1.5 pt-1">
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">location_on</span>
<span class="truncate">شارع الجمهورية، حي النور</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">call</span>
<span class="font-mono text-body-sm" dir="ltr">050-247-0884</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-[18px]">vaccines</span>
<span>توفير فوري للأدوية النادرة والحرجة</span>
</div>
</div>
</div>
<button class="w-full py-3 bg-surface-container-low hover:bg-primary-container hover:text-on-primary text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer group-hover:bg-primary-container group-hover:text-on-primary" onclick="window.orderFromPharmacy('صيدلية زهرة النيل')" type="button">
<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
<span>طلب دواء من هذه الصيدلية</span>
</button>
</div>
</div>
</section>
<!-- 4. Recent Orders Section -->
<section class="space-y-space-lg">
<div class="flex items-center justify-between">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[24px]">receipt_long</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">طلباتي الأخيرة</h2>
</div>
<a class="font-label-lg text-label-lg text-primary hover:text-secondary font-bold flex items-center gap-1 transition-colors" href="/patient/home" onclick="window.showToast('جاري فتح سجل الطلبات الكامل...'); return false;">
<span>عرض كل الطلبات</span>
<span class="material-symbols-outlined text-[18px] transform rotate-180">arrow_back</span>
</a>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg">
<!-- Order Card 1 -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm hover:shadow-md transition-all space-y-space-md flex flex-col justify-between">
<div class="space-y-space-sm">
<div class="flex items-center justify-between border-b pb-3" style="border-color: #eeeeef;">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm font-mono text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">#ORD-9281</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">أمس، 04:30 م</span>
</div>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                تم التوصيل بنجاح
              </span>
</div>
<div class="flex items-center gap-space-md pt-2">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[32px]">medication_liquid</span>
</div>
<div class="space-y-0.5">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">أوجمنتين 1 جم (Augmentin 1g)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">الصيدلية: صيدلية صيدلية الشفاء الحديثة</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">عبوة واحدة • مضاد حيوي واسع المجال</p>
</div>
</div>
</div>
<div class="flex items-center gap-space-sm pt-space-xs">
<button class="flex-1 py-2.5 bg-primary-container hover:bg-secondary-container text-on-primary font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer shadow-sm" onclick="window.reorderMedicine('#ORD-9281', 'أوجمنتين 1 جم')" type="button">
<span class="material-symbols-outlined text-[18px]">replay</span>
<span>إعادة الطلب</span>
</button>
<button class="px-space-md py-2.5 bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all cursor-pointer" onclick="window.showToast('تفاصيل الوصفة الطبية لطلب #ORD-9281')" type="button">
<span>تفاصيل الفاتورة</span>
</button>
</div>
</div>
<!-- Order Card 2 -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm hover:shadow-md transition-all space-y-space-md flex flex-col justify-between">
<div class="space-y-space-sm">
<div class="flex items-center justify-between border-b pb-3" style="border-color: #eeeeef;">
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm font-mono text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">#ORD-9304</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">اليوم، 11:15 ص</span>
</div>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-50 text-amber-800 font-label-sm text-label-sm font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-ping"></span>
                قيد التجهيز بالصيدلية
              </span>
</div>
<div class="flex items-center gap-space-md pt-2">
<div class="w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-primary text-[32px]">pill</span>
</div>
<div class="space-y-0.5">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">بنادول إكسترا (Panadol Extra)</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">الصيدلية: صيدلية الدواء المتميزة</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">عبوتان • شريط 24 قرص</p>
</div>
</div>
</div>
<div class="flex items-center gap-space-sm pt-space-xs">
<button class="flex-1 py-2.5 bg-secondary hover:bg-primary-container text-on-secondary font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer shadow-sm" onclick="window.trackOrder('#ORD-9304')" type="button">
<span class="material-symbols-outlined text-[18px]">local_shipping</span>
<span>تتبع الطلب مباشرة</span>
</button>
<button class="px-space-md py-2.5 bg-surface-container-low hover:bg-surface-container-high text-on-surface font-label-lg text-label-lg font-bold rounded-xl transition-all cursor-pointer flex items-center gap-1" onclick="window.showToast('جاري الاتصال بصيدلية الدواء المتميزة...')" type="button">
<span class="material-symbols-outlined text-[18px]">call</span>
<span>الصيدلية</span>
</button>
</div>
</div>
</div>
</section>
<!-- 5. Direct Order Action Banner -->
<section class="bg-gradient-to-r from-primary via-primary-container to-secondary-container text-on-primary rounded-2xl p-space-lg sm:p-space-xl shadow-lg relative overflow-hidden">
<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="space-y-space-xs text-center md:text-right max-w-xl">
<span class="px-space-md py-1 rounded-full bg-surface-container-lowest/20 text-on-primary font-label-sm text-label-sm inline-block">طلب جديد ومباشر</span>
<h3 class="font-headline-lg text-headline-lg font-bold text-on-primary">لديك وصفة طبية أو دواء محدد؟</h3>
<p class="font-body-md text-body-md text-on-primary-container leading-relaxed">
            ارفع صورتك الطبية أو اختر الأدوية مباشرة لإرسال الطلب لأقرب صيدلية تلبي احتياجاتك في دقائق معدودة.
          </p>
</div>
<div class="flex flex-col sm:flex-row items-center gap-space-md w-full md:w-auto shrink-0">
<button class="w-full sm:w-auto px- space-lg py-3.5 bg-surface-container-lowest text-primary hover:bg-surface-container-low font-label-lg text-label-lg font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-space-xs cursor-pointer active:scale-95" onclick="window.goToCheckoutModal('prescription')" type="button">
<span class="material-symbols-outlined text-[20px]">upload_file</span>
<span>رفع وصفة طبية (روشتة)</span>
</button>
<button class="w-full sm:w-auto px-space-lg py-3.5 bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-on-primary font-label-lg text-label-lg font-bold rounded-xl transition-all flex items-center justify-center gap-space-xs cursor-pointer" onclick="window.goToCheckoutModal('new_order')" type="button">
<span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
<span>طلب الدواء وإتمام الطلب</span>
</button>
</div>
</div>
</section>
</div>
<!-- Floating Direct Checkout Floating Action Button -->
<aside class="fixed bottom-6 right-6 z-40">
<button aria-label="طلب دواء عاجل" class="group relative flex items-center gap-space-sm bg-primary-container hover:bg-secondary-container text-on-primary pl-5 pr-4 py-3.5 rounded-full shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer" onclick="window.goToCheckoutModal('express')" type="button">
<span class="material-symbols-outlined text-[24px]">medication</span>
<span class="font-label-lg text-label-lg font-bold">طلب دواء عاجل</span>
<span class="flex h-3 w-3 relative">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
<span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
</span>
</button>
</aside>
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
      window.showToast('جاري البحث في الصيدليات القريبة عن: "' + term + '"');
    };

    window.locateUserPharmacies = function() {
      var btn = document.getElementById('gpsLocationBtn');
      if (btn) {
        btn.classList.add('opacity-75');
      }
      window.showToast('جاري تحديد موقعك الجغرافي بدقة...');
      setTimeout(function() {
        if (btn) btn.classList.remove('opacity-75');
        window.showToast('تم تحديث قائمة الصيدليات الأقرب إليك حسب موقعك الحالي.');
      }, 1200);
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
      if (type === 'prescription') {
        window.showToast('تم فتح نافذة تحميل الروشتة الطبية وتحديد الصيدلية.');
      } else {
        window.showToast('جاري الانتقال إلى صفحة إتمام الطلب والدفع...');
      }
    };
  </script>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary font-bold">دوائي</span><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
