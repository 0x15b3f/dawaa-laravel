@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary-fixed-dim":"#ffb4ab","inverse-primary":"#ffb4ab","error":"#ba1a1a","tertiary-fixed-dim":"#c8c6c5","on-secondary-fixed":"#410002","secondary-container":"#de2e2c","on-secondary-container":"#fffbff","surface-container-high":"#e8e8e9","inverse-on-surface":"#f0f1f2","on-tertiary-fixed-variant":"#474746","on-secondary":"#ffffff","outline":"#8f6f6c","surface":"#f9f9fa","on-error":"#ffffff","on-surface-variant":"#5b403d","on-primary-fixed-variant":"#93000b","on-surface":"#1a1c1d","secondary-fixed-dim":"#ffb4ab","surface-container-lowest":"#ffffff","on-background":"#1a1c1d","on-primary":"#ffffff","surface-bright":"#f9f9fa","on-tertiary":"#ffffff","background":"#f9f9fa","primary-fixed":"#ffdad6","on-tertiary-fixed":"#1c1b1b","surface-container":"#eeeeef","tertiary-fixed":"#e5e2e1","surface-container-highest":"#e2e2e3","on-secondary-fixed-variant":"#93000d","secondary":"#b90c17","primary-container":"#b91c1c","on-tertiary-container":"#dbd8d7","surface-variant":"#e2e2e3","surface-container-low":"#f3f3f4","inverse-surface":"#2f3132","secondary-fixed":"#ffdad6","on-error-container":"#93000a","outline-variant":"#e4beb9","primary":"#93000b","on-primary-fixed":"#410002","tertiary-container":"#5f5e5e","surface-tint":"#b91c1c","surface-dim":"#dadadb","on-primary-container":"#ffcdc7","tertiary":"#474646","error-container":"#ffdad6"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"gutter":"1.5rem","space-md":"1rem","margin":"3rem","space-lg":"1.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-xl":"2.5rem","margin-mobile":"1.25rem","space-sm":"0.5rem"},"fontFamily":{"label-sm":["Cairo"],"headline-sm":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"label-md":["Cairo"],"body-sm":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"display-lg":["Cairo"],"headline-lg-mobile":["Cairo"],"label-lg":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}]}}}}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 w-full px-gutter flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-lg shrink-0"><div class="flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">دوائي</span><span class="font-label-sm text-label-sm text-primary-container font-semibold -mt-space-xs">بوابة الصيدليات المعتمدة</span></div></div><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-lg shadow-sm"><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-dashboard" href="/pharmacy/dashboard">لوحة التحكم</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="medications-and-inventory" href="/pharmacy/inventory">الأدوية والمخزون</a><a aria-current="page" class="px-space-md py-space-sm transition-all bg-primary-container text-on-primary font-bold rounded-lg shadow-sm" data-path="patient-orders" href="/pharmacy/orders">طلبات المرضى</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-reports" href="/pharmacy/reports">التقارير</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-profile" href="/pharmacy/dashboard">بيانات الصيدلية</a></nav></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="التنبيهات الطبية والمخزون" class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[24px]">notifications</span><span class="absolute top-2 left-2 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="hidden sm:flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-xs rounded-xl"><div class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></div><div class="flex flex-col text-right"><span class="font-label-md text-label-md text-on-surface font-semibold">صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">متصل بالمنظومة</span></div></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><a aria-label="تسجيل الخروج" class="flex items-center gap-space-xs px-space-md py-space-sm rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="pharmacy-login" href="/pharmacy/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden md:inline font-semibold">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-background min-h-screen"><div class="flex flex-col w-full">
<div class="w-full max-w-7xl mx-auto px-gutter py-space-xl flex flex-col gap-space-lg">
<!-- Header Section with Live Status Indicator -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-sm text-primary-container">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">sync_saved_locally</span>
<span class="font-label-md text-label-md uppercase tracking-wider">نظام الربط الحي والمزامنة الفورية للمرضى</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">طلبات المرضى والوصفات الواردة</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          إدارة مراجعة وتجهيز الوصفات الطبية، والتحقق السريري من التداخلات الدوائية مع المزامنة التلقائية لشاشة تتبع المريض.
        </p>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<div class="flex items-center gap-space-xs bg-surface-container px-space-md py-space-sm rounded-xl">
<span class="material-symbols-outlined text-primary-container text-[20px]">notifications_active</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">3 طلبات تستوجب التحقق الفوري</span>
</div>
<button class="p-space-sm rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface transition-colors" onclick="location.reload()" title="تحديث القائمة" type="button">
<span class="material-symbols-outlined text-[20px]">refresh</span>
</button>
</div>
</div>
<!-- Live Metrics Counter Strip -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-error-container text-on-error-container flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">emergency</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">3</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">بحاجة لإجراء عاجل</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">inventory_2</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">5</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">قيد التجهيز والتغليف</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">directions_bike</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">2</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">خرجت للتوصيل الفعلي</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">32</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">مكتملة ومُسلّمة اليوم</span>
</div>
</div>
</div>
<!-- Navigation Filter Tabs -->
<div class="w-full flex items-center overflow-x-auto pb-space-xs gap-space-xs">
<button class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-surface-container text-on-surface-variant hover:text-on-surface transition-all whitespace-nowrap">
        الكل (42)
      </button>
<button class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-primary-container text-on-primary shadow-sm whitespace-nowrap flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-on-primary animate-ping"></span>
        طلبات جديدة بحاجة لاتخاذ إجراء (3)
      </button>
<button class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-surface-container text-on-surface-variant hover:text-on-surface transition-all whitespace-nowrap">
        قيد التجهيز والتغليف (5)
      </button>
<button class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-surface-container text-on-surface-variant hover:text-on-surface transition-all whitespace-nowrap">
        خرج للتوصيل (2)
      </button>
<button class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-surface-container text-on-surface-variant hover:text-on-surface transition-all whitespace-nowrap">
        مكتملة (32)
      </button>
</div>
<!-- Interactive Orders Workbench Split Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Panel (Order Selection List) - 5 Cols on LG -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<!-- Active Active Order Card (ORD-9304) -->
<div class="cursor-pointer bg-surface-container-lowest p-space-md rounded-2xl shadow-md transition-all relative overflow-hidden bg-gradient-to-l from-primary/5 via-transparent to-transparent" id="card-9304" onclick="selectOrder('9304')">
<div class="flex items-start justify-between gap-space-sm mb-space-sm">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold tracking-tight">#ORD-9304</span>
<span class="bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm px-space-sm py-0.5 rounded-lg">قيد التجهيز</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">منذ 14 دقيقة</span>
</div>
<div class="flex items-center gap-space-sm mb-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center font-bold text-on-surface text-label-lg shrink-0">
              أع
            </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-on-surface font-bold truncate">أحمد عبد الله عبد الرحمن</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">استلام ذاتي من الصيدلية</span>
</div>
</div>
<!-- Allergy Safety Badge Warning -->
<div class="bg-error-container/40 p-space-xs px-space-sm rounded-lg flex items-center gap-space-xs mb-space-sm">
<span class="material-symbols-outlined text-primary-container text-[18px]">verified</span>
<span class="font-label-sm text-label-sm text-primary font-bold">فحص السلامة: حساس للبنسلين (آمن مع الطلب الحالي)</span>
</div>
<div class="flex items-center justify-between pt-space-xs text-on-surface-variant font-label-md text-label-md">
<span>بنادول إكسترا (عبوتان)</span>
<span class="font-bold text-on-surface">28.00 ج.م</span>
</div>
</div>
<!-- Incoming Unprocessed Order Card (ORD-9305) -->
<div class="cursor-pointer bg-surface-container-lowest p-space-md rounded-2xl shadow-sm hover:shadow-md transition-all relative" id="card-9305" onclick="selectOrder('9305')">
<div class="flex items-start justify-between gap-space-sm mb-space-sm">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">#ORD-9305</span>
<span class="bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm px-space-sm py-0.5 rounded-lg animate-pulse">طلب جديد</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">منذ دقيقتين</span>
</div>
<div class="flex items-center gap-space-sm mb-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center font-bold text-on-surface text-label-lg shrink-0">
              سم
            </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-on-surface font-bold truncate">سارة محمد المنصور</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">توصيل سريع - حي السلام</span>
</div>
</div>
<div class="bg-surface-container-low p-space-xs px-space-sm rounded-lg flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm text-on-surface-variant">فيتامين د3 كبسولات جيلاتينية</span>
<span class="font-label-sm text-label-sm text-on-surface font-bold">64.00 ج.م</span>
</div>
<div class="flex items-center gap-space-xs text-primary-container font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">pending_actions</span>
<span>بانتظار تأكيد وتوفر المخزون للصيدلية</span>
</div>
</div>
<!-- Completed Archived Order Card (ORD-9281) -->
<div class="cursor-pointer bg-surface-container-lowest p-space-md rounded-2xl shadow-sm hover:shadow-md transition-all opacity-85" id="card-9281" onclick="selectOrder('9281')">
<div class="flex items-start justify-between gap-space-sm mb-space-sm">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">#ORD-9281</span>
<span class="bg-surface-container text-on-surface-variant font-label-sm text-label-sm px-space-sm py-0.5 rounded-lg">مكتمل ومُسلَّم</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">اليوم 10:15 ص</span>
</div>
<div class="flex items-center gap-space-sm mb-space-sm">
<div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center font-bold text-on-surface text-label-lg shrink-0">
              فع
            </div>
<div class="flex flex-col min-w-0">
<span class="font-label-lg text-label-lg text-on-surface font-bold truncate">محمود إبراهيم</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">وصفة طبية معتمدة #RX-4481</span>
</div>
</div>
<div class="flex items-center justify-between text-on-surface-variant font-label-md text-label-md">
<span>أوجمنتين 1 جم (مضاد حيوي)</span>
<span class="font-bold text-on-surface">58.50 ج.م</span>
</div>
</div>
</div>
<!-- Right Panel (Interactive Order Action & Patient View) - 7 Cols on LG -->
<div class="lg:col-span-7 flex flex-col gap-space-md" id="order-details-view">
<!-- Live Action Card for Active Order #ORD-9304 -->
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-lg">
<!-- Top Order Header & Status Bar -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md pb-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs">
<span class="font-headline-sm text-headline-sm text-on-surface font-black">الطلب #ORD-9304</span>
<span class="material-symbols-outlined text-primary-container text-[20px]">verified</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">مُقدم عبر تطبيق دوائي للمرضى • الدفع مؤكد</span>
</div>
<div class="flex items-center gap-space-xs">
<span class="px-space-md py-space-xs rounded-full bg-primary-fixed text-on-primary-fixed font-label-md text-label-md font-bold flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                قيد التجهيز الآن
              </span>
</div>
</div>
<!-- Patient Information Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs bg-surface-container-low p-space-md rounded-xl">
<span class="font-label-sm text-label-sm text-on-surface-variant">بيانات المريض</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">أحمد عبد الله عبد الرحمن</span>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm mt-space-xs">
<span class="material-symbols-outlined text-[18px]">phone</span>
<span dir="ltr">0100 123 4567</span>
</div>
</div>
<div class="flex flex-col gap-space-xs bg-surface-container-low p-space-md rounded-xl">
<span class="font-label-sm text-label-sm text-on-surface-variant">طريقة وتوقيت الاستلام</span>
<div class="flex items-center gap-space-xs text-primary-container font-bold font-headline-sm text-headline-sm">
<span class="material-symbols-outlined text-[22px]">store</span>
<span>استلام ذاتي من الصيدلية</span>
</div>
<div class="flex items-center gap-space-xs text-on-surface-variant font-body-sm text-body-sm mt-space-xs">
<span class="material-symbols-outlined text-[18px]">schedule</span>
<span>موعد وصول المريض التقريبي: 12:45 ظهراً</span>
</div>
</div>
</div>
<!-- Clinical Allergy Alert Banner -->
<div class="bg-primary-fixed/30 p-space-md rounded-xl flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">health_and_safety</span>
</div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary font-bold">سجل الحساسية والتعارض الدوائي للمريض</span>
<p class="font-body-sm text-body-sm text-on-surface">
                المريض مسجل لديه حساسية مسبقة من عائلة <span class="font-bold underline">البنسلين (Penicillin Allergy)</span>. تم فحص تركيبة الباراسيتامول المكونة لدواء بنادول إكسترا، وتأكد خلوه التام من أي تعارض تحسسي.
              </p>
</div>
</div>
<!-- Medication Items Breakdown -->
<div class="flex flex-col gap-space-sm">
<span class="font-label-lg text-label-lg text-on-surface font-bold">الأدوية المعتمدة في هذا الطلب</span>
<div class="flex items-center justify-between p-space-md bg-surface-container-low rounded-xl">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-xl bg-surface-container-lowest overflow-hidden flex items-center justify-center shrink-0 shadow-sm">
<img class="w-full h-full object-cover" data-alt="A clean pharmaceutical pack of Panadol Extra red box on a pure soft white background with warm medical lighting and high clinical clarity" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBKdGzsd1GZO1moDyzJku9zJwr9yhr7R8zddE7yGCFkoGrSI06nY5aYpsFpBSYQPG45SS83kkASqcit7VFJIRRbVuk0ixvQ_CZkc2xbbK1RM83GBdAHVdsZYUJdzm3enbnSwzeNtOu72EpG9TBnBdhV9MbGkVON_ddish5skygzf2R-rMFy15hQFcrv2oly8QUvBv-GrDw3AtzwtZ5IsOYwIrTcynEJItsazXWT0Gjh"/>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">بنادول إكسترا 500 ملغ (Panadol Extra)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">التركيبة: باراسيتامول 500 ملغ + كافيين 65 ملغ • عبوتان (14 قرص لكل عبوة)</span>
<span class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">رمز الدواء المعتمد هيئة الدواء المصرية: #MED-94028</span>
</div>
</div>
<div class="flex flex-col items-end">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">28.00 ج.م</span>
<span class="font-label-sm text-label-sm text-emerald-700 font-semibold">مدفوع إلكترونياً (مدى)</span>
</div>
</div>
</div>
<!-- Interactive Action Buttons for Pharmacist -->
<div class="flex flex-col gap-space-sm bg-surface-container-low p-space-md rounded-xl">
<span class="font-label-md text-label-md text-on-surface font-bold">تحديث حالة الطلب السريرية (ينعكس فوراً للمريض):</span>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm">
<button class="flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-primary-container text-on-primary hover:bg-secondary transition-all shadow-sm" onclick="notifyPatient('جاهز للاستلام')" type="button">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                جاهز للاستلام الفوري
              </button>
<button class="flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-surface-container text-on-surface hover:bg-surface-container-high transition-all" onclick="notifyPatient('تم التسليم')" type="button">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
                تم تسليم الدواء للمريض
              </button>
<button class="flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold bg-error-container text-on-error-container hover:bg-error/20 transition-all" onclick="notifyPatient('إلغاء الطلب')" type="button">
<span class="material-symbols-outlined text-[20px]">cancel</span>
                إلغاء الطلب
              </button>
</div>
<!-- Pharmacist Notes to Patient Input -->
<div class="flex flex-col gap-space-xs mt-space-sm">
<label class="font-label-md text-label-md text-on-surface font-semibold flex items-center justify-between" for="pharmacist-note">
<span>إضافة إرشادات أو ملاحظات الصيدلي للمريض</span>
<span class="text-on-surface-variant font-label-sm text-label-sm">تظهر في بطاقة الدواء للمريض</span>
</label>
<div class="flex gap-space-xs">
<input class="flex-1 bg-surface-container-lowest px-space-md py-space-sm rounded-xl text-on-surface font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary-container/20" id="pharmacist-note" placeholder="مثال: يرجى تناول حبة بعد الأكل وتجنب شرب القهوة مع الدواء..." type="text"/>
<button class="px-space-md py-space-sm bg-surface-container text-on-surface font-label-md text-label-md font-bold rounded-xl hover:bg-surface-container-high transition-colors" onclick="sendPharmacistNote()" type="button">
                  إرسال للمريض
                </button>
</div>
</div>
</div>
<!-- Live Audit Log & Patient Synchronization Sync Line -->
<div class="flex flex-col gap-space-xs border-t pt-space-md border-surface-container">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface font-bold">سجل حركة الوصفة والمزامنة مع واجهة المريض:</span>
<span class="font-label-sm text-label-sm text-emerald-700 flex items-center gap-1">
<span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                قناة الاتصال اللحظي WebSockets نشطة
              </span>
</div>
<div class="flex flex-col gap-space-xs mt-space-xs font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[16px]">done</span>
                  تم استلام الطلب والتحقق المالي من بوابة الدفع الإلكتروني
                </span>
<span class="font-label-sm text-label-sm">11:58 ص</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary-container text-[16px]">done</span>
                  تم الفحص التلقائي للحساسية وتطابق الوصفة الطبية
                </span>
<span class="font-label-sm text-label-sm">12:00 م</span>
</div>
<div class="flex items-center justify-between text-primary font-semibold">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px]">sync</span>
                  بدء تجهيز العبوة وتأكيد رقم التشغيلة هيئة الدواء المصرية بواسطة الصيدلي المناوب
                </span>
<span class="font-label-sm text-label-sm">12:05 م (الآن)</span>
</div>
</div>
</div>
</div>
<!-- Feedback Flash Notification Container -->
<div class="hidden bg-surface-container-high text-on-surface p-space-md rounded-xl shadow-md flex items-center justify-between transition-all" id="sync-toast">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary-container text-[24px]">cloud_done</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md font-bold" id="toast-title">تم التحديث بنجاح</span>
<span class="font-body-sm text-body-sm text-on-surface-variant" id="toast-desc">تم إشعار المريض فورياً وتحديث حالة التتبع لديه.</span>
</div>
</div>
<button class="p-space-xs rounded-lg text-on-surface-variant hover:text-on-surface" onclick="document.getElementById('sync-toast').classList.add('hidden')">
<span class="material-symbols-outlined text-[18px]">close</span>
</button>
</div>
</div>
</div>
</div>
</div>
<script>
  function selectOrder(orderId) {
    // Visual toggle for order selection
    ['9304', '9305', '9281'].forEach(id => {
      const el = document.getElementById('card-' + id);
      if (el) {
        if (id === orderId) {
          el.classList.add('shadow-md', 'bg-gradient-to-l', 'from-primary/5', 'via-transparent', 'to-transparent');
          el.classList.remove('opacity-85');
        } else {
          el.classList.remove('shadow-md', 'bg-gradient-to-l', 'from-primary/5', 'via-transparent', 'to-transparent');
          el.classList.add('opacity-85');
        }
      }
    });

    if (orderId === '9305') {
      showToast('عرض تفاصيل الطلب #ORD-9305', 'المريضة سارة محمد المنصور - طلب جديد يتطلب القبول');
    } else if (orderId === '9281') {
      showToast('عرض تفاصيل الطلب #ORD-9281', 'المريض محمود إبراهيم - طلب مكتمل ومؤرشف');
    } else {
      showToast('الطلب النشط #ORD-9304', 'أحمد عبد الله عبد الرحمن - قيد التجهيز والتغليف');
    }
  }

  function notifyPatient(statusName) {
    showToast('تم تحديث حالة الطلب إلى: ' + statusName, 'تم إرسال إشعار فوري لهاتف المريض وتم تحديث شاشة التتبع لديه.');
  }

  function sendPharmacistNote() {
    const note = document.getElementById('pharmacist-note').value;
    if (note.trim() === '') {
      showToast('يرجى كتابة الملاحظة أولاً', 'الحقل فارغ.');
      return;
    }
    showToast('تم حفظ وإرسال الملاحظة', 'تم إدراج التوجيه الطبي في صفحة تفاصيل الطلب لدى المريض بنجاح.');
    document.getElementById('pharmacist-note').value = '';
  }

  function showToast(title, desc) {
    const toast = document.getElementById('sync-toast');
    document.getElementById('toast-title').innerText = title;
    document.getElementById('toast-desc').innerText = desc;
    toast.classList.remove('hidden');
    setTimeout(() => {
      toast.classList.add('hidden');
    }, 4500);
  }
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-1px_12px_rgba(23,23,23,0.03)] py-space-lg"><div class="w-full px-gutter flex flex-col md:flex-row items-center justify-between gap-space-md text-center md:text-right"><div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm"><span class="material-symbols-outlined text-primary-container text-[20px]">verified_user</span><span>منصة دوائي - بوابة الصيدليات المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant"><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">الامتثال لمعايير هيئة الدواء المصرية هيئة الدواء المصرية</span><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">معايير الربط الأمني HL7</span></div></div></footer>
@endsection
