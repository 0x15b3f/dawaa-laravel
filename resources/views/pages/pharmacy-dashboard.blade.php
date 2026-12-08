@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary-fixed-dim":"#ffb4ab","inverse-primary":"#ffb4ab","error":"#ba1a1a","tertiary-fixed-dim":"#c8c6c5","on-secondary-fixed":"#410002","secondary-container":"#de2e2c","on-secondary-container":"#fffbff","surface-container-high":"#e8e8e9","inverse-on-surface":"#f0f1f2","on-tertiary-fixed-variant":"#474746","on-secondary":"#ffffff","outline":"#8f6f6c","surface":"#f9f9fa","on-error":"#ffffff","on-surface-variant":"#5b403d","on-primary-fixed-variant":"#93000b","on-surface":"#1a1c1d","secondary-fixed-dim":"#ffb4ab","surface-container-lowest":"#ffffff","on-background":"#1a1c1d","on-primary":"#ffffff","surface-bright":"#f9f9fa","on-tertiary":"#ffffff","background":"#f9f9fa","primary-fixed":"#ffdad6","on-tertiary-fixed":"#1c1b1b","surface-container":"#eeeeef","tertiary-fixed":"#e5e2e1","surface-container-highest":"#e2e2e3","on-secondary-fixed-variant":"#93000d","secondary":"#b90c17","primary-container":"#b91c1c","on-tertiary-container":"#dbd8d7","surface-variant":"#e2e2e3","surface-container-low":"#f3f3f4","inverse-surface":"#2f3132","secondary-fixed":"#ffdad6","on-error-container":"#93000a","outline-variant":"#e4beb9","primary":"#93000b","on-primary-fixed":"#410002","tertiary-container":"#5f5e5e","surface-tint":"#b91c1c","surface-dim":"#dadadb","on-primary-container":"#ffcdc7","tertiary":"#474646","error-container":"#ffdad6"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"gutter":"1.5rem","space-md":"1rem","margin":"3rem","space-lg":"1.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-xl":"2.5rem","margin-mobile":"1.25rem","space-sm":"0.5rem"},"fontFamily":{"label-sm":["Cairo"],"headline-sm":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"label-md":["Cairo"],"body-sm":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"display-lg":["Cairo"],"headline-lg-mobile":["Cairo"],"label-lg":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}]}}}}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 w-full px-gutter flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-lg shrink-0"><div class="flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">دوائي</span><span class="font-label-sm text-label-sm text-primary-container font-semibold -mt-space-xs">بوابة الصيدليات المعتمدة</span></div></div><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-lg shadow-sm"><a aria-current="page" class="px-space-md py-space-sm transition-all bg-primary-container text-on-primary font-bold rounded-lg shadow-sm" data-path="pharmacy-dashboard" href="/pharmacy/dashboard">لوحة التحكم</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="medications-and-inventory" href="/pharmacy/inventory">الأدوية والمخزون</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="patient-orders" href="/pharmacy/orders">طلبات المرضى</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-reports" href="/pharmacy/reports">التقارير</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-profile" href="/pharmacy/dashboard">بيانات الصيدلية</a></nav></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="التنبيهات الطبية والمخزون" class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[24px]">notifications</span><span class="absolute top-2 left-2 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="hidden sm:flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-xs rounded-xl"><div class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></div><div class="flex flex-col text-right"><span class="font-label-md text-label-md text-on-surface font-semibold">صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">متصل بالمنظومة</span></div></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><a aria-label="تسجيل الخروج" class="flex items-center gap-space-xs px-space-md py-space-sm rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="pharmacy-login" href="/pharmacy/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden md:inline font-semibold">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-background min-h-screen"><div class="flex flex-col w-full">
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
<!-- Top Pharmacy Welcome & Operation Banner -->
<div class="relative overflow-hidden rounded-2xl bg-surface-container-lowest p-6 sm:p-8 shadow-sm">
<div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-primary-fixed/20 blur-3xl pointer-events-none"></div>
<div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
<div class="space-y-3">
<div class="flex items-center gap-2">
<span class="inline-flex items-center px-3 py-1 rounded-full text-label-sm font-label-sm bg-primary-fixed text-on-primary-fixed">
              كود المنشأة: <span dir="ltr">{{ $pharmacist->license_no ?: ($pharmacy->id ? 'DW-PH-' . $pharmacy->id : '—') }}</span>
            </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm font-label-sm bg-surface-container text-on-surface-variant">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
              المزامنة الحية للمخزون نشطة
            </span>
</div>
<div class="space-y-1">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">
              مرحباً بكم، صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }}
              <span class="text-primary font-normal text-headline-sm font-headline-sm block sm:inline sm:mr-2">
                (فرع المنصورة)
              </span>
</h1>
<p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">schedule</span>
              استقبال طلبات المرضى والوصفات الإلكترونية متاح على مدار 24/7 عبر شبكة دوائي الموحدة
            </p>
</div>
</div>
<div class="flex flex-wrap items-center gap-3 shrink-0">
<button class="px-5 py-3 rounded-xl bg-surface-container-low text-on-surface hover:bg-surface-container transition-all flex items-center gap-2 font-label-lg text-label-lg shadow-sm" onclick="openQuickUpdateModal()" type="button">
<span class="material-symbols-outlined text-[20px]">sync</span>
            تحديث سريع للمخزون
          </button>
<button class="px-5 py-3 rounded-xl bg-primary-container text-on-primary hover:bg-primary transition-all flex items-center gap-2 font-label-lg text-label-lg shadow-md" onclick="openNewMedModal()" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
            إضافة دواء جديد +
          </button>
</div>
</div>
</div>
<!-- Quick Vital Statistics Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<!-- Stat 1: Total Registered Meds -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي الأدوية المسجلة</span>
<div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-on-surface">
<span class="material-symbols-outlined text-[22px]">medication</span>
</div>
</div>
<div class="mt-4 flex items-baseline justify-between">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">{{ number_format($stockCount) }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">صنف معتمد</span>
</div>
<span class="font-label-sm text-label-sm text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">trending_up</span> +{{ number_format($medsThisMonth) }} هذا الشهر
          </span>
</div>
</div>
<!-- Stat 2: New Pending Orders (Alert) -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow relative overflow-hidden">
<div class="absolute -right-2 top-0 bottom-0 w-1.5 bg-secondary"></div>
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-secondary font-semibold">الطلبات الجديدة الواردة</span>
<div class="relative w-10 h-10 rounded-xl bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
<span class="material-symbols-outlined text-[22px]">notification_important</span>
<span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-secondary animate-ping"></span>
</div>
</div>
<div class="mt-4 flex items-baseline justify-between">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-secondary font-extrabold">{{ number_format($newOrders) }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">طلبات عاجلة</span>
</div>
<span class="font-label-sm text-label-sm text-on-secondary-container bg-secondary-container px-2.5 py-1 rounded-md font-bold">
            مراجعة فورية
          </span>
</div>
</div>
<!-- Stat 3: Processing -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">الطلبات قيد التجهيز</span>
<div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">hourglass_top</span>
</div>
</div>
<div class="mt-4 flex items-baseline justify-between">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">{{ number_format($pharmacy->orders()->whereIn('status', ['review','preparing'])->count()) }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">طلبات جارية</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2.5 py-1 rounded-md">
            في منطقة التحضير
          </span>
</div>
</div>
<!-- Stat 4: Completed Today -->
<div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md text-on-surface-variant">الطلبات المكتملة اليوم</span>
<div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">task_alt</span>
</div>
</div>
<div class="mt-4 flex items-baseline justify-between">
<div class="flex items-baseline gap-2">
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">{{ number_format($deliveredToday) }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">طلب مسلم</span>
</div>
<span class="font-label-sm text-label-sm text-emerald-800 bg-emerald-100/70 px-2.5 py-1 rounded-md font-semibold">
            {{ $completionRate }}% نسبة الإنجاز
          </span>
</div>
</div>
</div>
<!-- Main Workspace Split: Orders and Inventory Intelligence -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
<!-- Primary Column: Patient Orders (8 cols) -->
<div class="lg:col-span-8 space-y-6">
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-7">
<div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 gap-4">
<div class="space-y-1">
<h2 class="font-headline-md text-headline-md text-on-surface font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-primary-container text-[24px]">receipt_long</span>
                أحدث طلبات المرضى الواردة
              </h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">
                قائمة متزامنة مباشرة مع طلبات المرضى وتحديثات الأطباء المعالجين
              </p>
</div>
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">محدث الآن</span>
</div>
</div>
<!-- Orders List Container -->
<div class="space-y-4">
@forelse($incoming as $order)
<div class="bg-surface-container-low rounded-xl p-5 hover:shadow-sm transition-all space-y-4" id="order-{{ $order->id }}">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3">
<div class="flex items-center gap-3">
<span class="px-2.5 py-1 rounded-lg bg-surface-container-highest font-mono font-label-md text-label-md text-on-surface" dir="ltr">#{{ $order->code }}</span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-label-sm font-label-sm {{ dw_status_class($order->status) }} font-semibold">{{ dw_status_label($order->status) }}</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">schedule</span>
{{ dw_date($order->created_at, 'Y-m-d h:i A') }}
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 py-1">
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">اسم المريض</span>
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-on-surface text-label-sm">{{ mb_substr($order->patient->name, 0, 1) }}</div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">{{ $order->patient->name }}</span>
</div>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الدواء المطلوب والكمية</span>
@foreach($order->items as $item)
<p class="font-body-sm text-body-sm text-on-surface font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[18px]">pill</span>
{{ $item->medicine_name }} ({{ $item->quantity }})
</p>
@endforeach
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الإجمالي &amp; الاستلام</span>
<div class="flex items-center justify-between md:justify-start md:gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold">{{ dw_money($order->total) }}</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">local_shipping</span>
{{ $order->fulfillment === 'delivery' ? 'توصيل منزلي' : 'استلام من الصيدلية' }}
</span>
</div>
</div>
</div>
<div class="pt-3 flex flex-wrap items-center justify-end gap-2.5">
<a class="px-4 py-2 rounded-lg bg-surface-container-highest text-on-surface hover:bg-primary-container hover:text-on-primary font-label-md text-label-md transition-colors flex items-center gap-1.5" href="{{ route('pharmacy.orders') }}">
<span class="material-symbols-outlined text-[18px]">visibility</span>
عرض الطلب وتحديث حالته
</a>
</div>
</div>
@empty
<div class="p-5 rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">لا توجد طلبات واردة لهذه الصيدلية بعد.</div>
@endforelse
</div>
</div>
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-7 space-y-4">
<div class="flex items-center justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">طلبات الصيدلية خلال الأسبوع</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $avgPrep ? 'متوسط زمن التجهيز حتى التسليم: ' . $avgPrep . ' دقيقة لكل طلب' : 'لا توجد طلبات مكتملة لحساب متوسط التجهيز بعد' }}</p>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-3 py-1 rounded-full">آخر 7 أيام</span>
</div>
<div class="pt-4 flex items-end justify-between gap-3 h-36">
@foreach($week as $day)
<div class="flex-1 h-full flex flex-col items-center justify-end gap-2">
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ number_format($day['count']) }}</span>
<div class="w-full rounded-t-lg bg-primary-container" style="height: {{ max(4, (int) round($day['count'] / $weekMax * 100)) }}%"></div>
</div>
@endforeach
</div>
<div class="flex justify-between text-label-sm font-label-sm text-on-surface-variant px-1">
@foreach($week as $day)
<span class="{{ $loop->last ? 'text-primary font-bold' : '' }}">{{ $day['label'] }}</span>
@endforeach
</div>
</div>
</div>
<!-- Secondary Column: Inventory Alerts & Branch Personnel (4 cols) -->
<div class="lg:col-span-4 space-y-6">
<!-- Low Inventory Critical Alert Card -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 space-y-5">
<div class="flex items-center justify-between pb-2">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">warning</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">أدوية منخفضة المخزون</h3>
<span class="font-label-sm text-label-sm text-secondary font-semibold">تحتاج إعادة توريد سريعة</span>
</div>
</div>
<button class="text-label-sm font-label-sm text-primary hover:underline" onclick="requestAllSupplies()" type="button">
              طلب توريد جماعي
            </button>
</div>
@forelse($lowStock as $stock)
@php($pct = min(100, (int) round($stock->quantity / $lowStockThreshold * 100)))
<div class="p-3.5 rounded-xl bg-surface-container-low space-y-3">
<div class="flex items-start justify-between">
<div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">{{ $stock->medicine->name_ar }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $stock->medicine->category ?: $stock->medicine->form }}</p>
</div>
<span class="px-2 py-0.5 rounded text-label-sm font-label-sm {{ $stock->quantity <= 0 ? 'bg-secondary text-on-secondary' : 'bg-amber-100 text-amber-900' }} font-bold">متبقي {{ number_format($stock->quantity) }} علبة</span>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span class="text-on-surface-variant">حد التنبيه الأدنى ({{ $lowStockThreshold }} علب)</span>
<span class="{{ $stock->quantity <= 0 ? 'text-secondary' : 'text-amber-800' }} font-bold">{{ $pct }}%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
<div class="h-full {{ $stock->quantity <= 0 ? 'bg-secondary' : 'bg-amber-500' }} rounded-full" style="width: {{ $pct }}%"></div>
</div>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm {{ $stock->quantity <= 0 ? 'text-secondary' : 'text-on-surface-variant' }} flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">{{ $stock->quantity <= 0 ? 'error' : 'inventory' }}</span>
{{ $stock->quantity <= 0 ? 'نفد المخزون' : 'يحتاج إعادة توريد' }}
</span>
<a class="px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm transition-colors" href="{{ route('pharmacy.inventory') }}">تحديث الكمية</a>
</div>
</div>
@empty
<div class="p-4 rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">كل الأصناف أعلى من حد التنبيه ({{ $lowStockThreshold }} علب).</div>
@endforelse
</div>
<!-- Duty Pharmacist Card -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 space-y-5">
<div class="flex items-center justify-between pb-2">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">المناوب الصيدلي الحالي</h3>
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-emerald-100 text-emerald-900 font-medium">
<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
              على رأس العمل
            </span>
</div>
<div class="flex items-center gap-4">
<div class="relative">
<img class="w-16 h-16 rounded-2xl object-cover shadow-sm bg-surface-container" data-alt="Professional Arabic female clinical pharmacist wearing white medical lab coat with stethoscope, smiling with confidence in modern bright pharmacy background" src="{{ asset('assets/photo-placeholder.svg') }}"/>
<span class="absolute -bottom-1 -left-1 w-4 h-4 bg-emerald-500 rounded-full ring-2 ring-surface-container-lowest flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[10px]">check</span>
</span>
</div>
<div class="space-y-0.5">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $pharmacist->name }}</h4>
<p class="font-body-sm text-body-sm text-primary font-semibold">الحساب المسؤول عن {{ $pharmacy->name }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">رخصة مهنية: <span dir="ltr">#{{ $pharmacist->license_no ?: '—' }}</span></p>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-3 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span>آخر دخول للحساب:</span>
<span class="font-semibold text-on-surface">{{ $pharmacist->last_login_at ? dw_date($pharmacist->last_login_at, 'Y-m-d h:i A') : 'أول جلسة' }}</span>
</div>
<div class="flex items-center justify-between">
<span>الوصفات المعتمدة اليوم:</span>
<span class="font-bold text-primary">{{ number_format($prescriptionsToday) }} وصفة</span>
</div>
</div>
<div class="pt-1 flex gap-2">
<button class="w-full py-2.5 rounded-xl bg-surface-container text-on-surface hover:bg-surface-container-high transition-colors font-label-md text-label-md flex items-center justify-center gap-2" onclick="alert('جاري الاتصال المباشر بغرفة الاستشارات السريرية...')" type="button">
<span class="material-symbols-outlined text-[18px]">chat</span>
              تواصل مع الصيدلي
            </button>
</div>
</div>
<!-- Branch Physical Specs & Location Info -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 space-y-4">
<div class="flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">معلومات الفرع والتشغيل</h3>
<span class="material-symbols-outlined text-on-surface-variant text-[20px]">storefront</span>
</div>
<div class="w-full h-32 rounded-xl bg-cover bg-center overflow-hidden shadow-inner relative flex items-end p-3" data-location="Takhassusi Branch, Mansoura, Egypt" style="background-image: url('{{ asset('assets/photo-placeholder.svg') }}')">
              {{ trim(($pharmacy->address ?: $pharmacy->area) . '، ' . $pharmacy->city, '، ') ?: 'لم يُسجل عنوان الفرع بعد' }}
</div>
<div class="space-y-2.5 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>حالة العمل:</span>
<span class="font-bold {{ $pharmacy->is_open ? 'text-emerald-700' : 'text-secondary' }}">{{ $pharmacy->is_open ? 'مفتوحة الآن' : 'مغلقة حالياً' }}</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-emerald-600">call</span>هاتف الفرع:</span>
<span class="font-bold text-on-surface" dir="ltr">{{ $pharmacy->phone ?: '—' }}</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>رسوم التوصيل:</span>
<span class="font-bold text-on-surface">{{ dw_money($pharmacy->delivery_fee) }}</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">medication</span>أصناف في المخزون:</span>
<span class="font-bold text-on-surface">{{ number_format($stockCount) }}</span>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Interactive Quick Action Toast Notification (Dynamic) -->
<div class="fixed bottom-6 left-6 z-50 transform translate-y-32 transition-transform duration-300 max-w-md bg-inverse-surface text-inverse-on-surface p-4 rounded-xl shadow-2xl flex items-center gap-3" id="pharmacy-toast">
<div class="w-8 h-8 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0" id="toast-icon-wrapper">
<span class="material-symbols-outlined text-[18px]" id="toast-icon">info</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold" id="toast-title">تنبيه النظام</span>
<span class="font-body-sm text-body-sm text-surface-variant" id="toast-message">تم استلام الإشعار بنجاح.</span>
</div>
</div>
</div>
<script>
  function showToast(title, message, isSuccess = true) {
    const toast = document.getElementById('pharmacy-toast');
    const toastTitle = document.getElementById('toast-title');
    const toastMsg = document.getElementById('toast-message');
    const toastIcon = document.getElementById('toast-icon');
    const iconWrapper = document.getElementById('toast-icon-wrapper');

    toastTitle.innerText = title;
    toastMsg.innerText = message;

    if (isSuccess) {
      toastIcon.innerText = 'check_circle';
      iconWrapper.className = 'w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0';
    } else {
      toastIcon.innerText = 'warning';
      iconWrapper.className = 'w-8 h-8 rounded-full bg-secondary-container text-white flex items-center justify-center shrink-0';
    }

    toast.classList.remove('translate-y-32');
    setTimeout(() => {
      toast.classList.add('translate-y-32');
    }, 4500);
  }

  function acceptOrder(orderId) {
    const card = document.getElementById(`order-${orderId}`);
    if (card) {
      card.style.transition = 'all 0.4s ease';
      card.style.opacity = '0.5';
      setTimeout(() => {
        showToast('تم قبول الطلب #' + orderId, 'تم نقل طلب المريض لقائمة التحضير وإشعار المريض بالموافقة.');
        card.style.opacity = '1';
        const badge = card.querySelector('.animate-pulse');
        if (badge) {
          badge.className = 'inline-flex items-center gap-1 px-3 py-1 rounded-full text-label-sm font-label-sm bg-amber-100 text-amber-900 font-semibold';
          badge.innerHTML = '<span class="material-symbols-outlined text-[14px]">hourglass_top</span> قيد التجهيز';
        }
      }, 400);
    }
  }

  function rejectOrder(orderId) {
    if (confirm('هل أنت متأكد من رغبتك في رفض الطلب؟ سيتم إشعار الطبيب والمريض بذلك.')) {
      const card = document.getElementById(`order-${orderId}`);
      if (card) {
        card.style.display = 'none';
        showToast('تم رفض الطلب #' + orderId, 'تم تسجيل سبب الرفض وإعادة توجيه الوصفة.', false);
      }
    }
  }

  function updateOrderStatus(orderId) {
    showToast('تحديث الحالة للطلب #' + orderId, 'تم تغيير الحالة إلى "جاهز للاستلام" وإرسال رمز التحقق (OTP) للمريض.');
  }

  function openOrderDetails(orderId) {
    showToast('تفاصيل الطلب #' + orderId, 'جاري جلب السجل الدوائي الكامل والوصفة الرقمية...');
  }

  function updateSingleStock(medName) {
    const newQty = prompt(`أدخل الكمية المتوفرة الجديدة لـ (${medName}):`, "24");
    if (newQty !== null && newQty !== "") {
      showToast('تحديث المخزون بنجاح', `تم تحديث كمية ${medName} إلى ${newQty} عبوة ومزامنتها في المنظومة.`);
    }
  }

  function requestAllSupplies() {
    showToast('طلب توريد آلي', 'تم إرسال أمر الشراء الإلكتروني للمستودع الإقليمي لجميع الأصناف المنخفضة.');
  }

  function openNewMedModal() {
    const name = prompt('أدخل الاسم التجاري للدواء الجديد:', '');
    if (name) {
      showToast('إضافة صنف جديد', `تم تسجيل ${name} وإرساله لهيئة الدواء المصرية هيئة الدواء المصرية للمطابقة.`);
    }
  }

  function openQuickUpdateModal() {
    showToast('مزامنة المخزون السريعة', 'تم فحص الباركود ومزامنة 840 صنف مع نظام الفوترة والمستودع المركزي.');
  }
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-1px_12px_rgba(23,23,23,0.03)] py-space-lg"><div class="w-full px-gutter flex flex-col md:flex-row items-center justify-between gap-space-md text-center md:text-right"><div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm"><span class="material-symbols-outlined text-primary-container text-[20px]">verified_user</span><span>منصة دوائي - بوابة الصيدليات المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant"><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">الامتثال لمعايير هيئة الدواء المصرية هيئة الدواء المصرية</span><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">معايير الربط الأمني HL7</span></div></div></footer>
@endsection
