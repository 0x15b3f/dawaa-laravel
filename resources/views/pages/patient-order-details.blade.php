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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">{{ auth()->user()->notifications()->whereNull('read_at')->count() }}</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()?->name ?: 'المريض' }}</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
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
<span class="text-primary font-bold" dir="ltr">#{{ $order->code }}</span>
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
<span class="px-space-sm py-1 rounded-full bg-primary-fixed text-primary font-label-md text-label-md font-bold">{{ $order->fulfillment === 'delivery' ? 'طلب توصيل منزلي' : 'طلب استلام من الصيدلية' }}</span>
<span class="text-on-surface-variant font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">schedule</span>
{{ dw_date($order->created_at, 'Y-m-d h:i A') }}
</span>
</div>
<div class="flex items-baseline gap-3 flex-wrap">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight" dir="ltr">#{{ $order->code }}</h1>
<span class="font-body-md text-body-md text-on-surface-variant">تم الإنشاء في {{ dw_date($order->created_at, 'Y-m-d') }}</span>
</div>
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
<span class="font-headline-sm text-headline-sm text-secondary font-bold">{{ dw_status_label($order->status) }}</span>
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
          آخر تحديث: {{ dw_date($order->updated_at, 'Y-m-d h:i A') }}
        </span>
</div>
<!-- Horizontal Stepper (Desktop & Tablet) / Vertical (Mobile) -->
@php($flow = ['new' => 'استلام الطلب', 'review' => 'تدقيق الوصفة', 'preparing' => 'تجهيز وتغليف بالصيدلية', 'ready' => 'خرج للتوصيل', 'delivered' => 'تم الاستلام بنجاح'])
@php($stepIndex = array_search($order->status, array_keys($flow), true))
@php($stepIndex = $stepIndex === false ? 0 : $stepIndex)
@php($history = $order->history->keyBy('status'))
@if(in_array($order->status, ['rejected', 'cancelled'], true))
<div class="bg-error-container text-on-error-container rounded-xl p-space-md font-label-lg text-label-lg font-bold">هذا الطلب {{ dw_status_label($order->status) }}.</div>
@else
<div class="relative grid grid-cols-1 md:grid-cols-5 gap-space-md md:gap-2">
@foreach($flow as $key => $label)
@php($i = $loop->index)
@php($state = $i < $stepIndex ? 'done' : ($i === $stepIndex ? 'active' : 'todo'))
<div class="flex md:flex-col items-center gap-space-sm relative group {{ $state === 'todo' ? 'opacity-60' : '' }}">
@if($state === 'active')
<div class="relative flex items-center justify-center shrink-0 z-10">
<span class="absolute inline-flex h-14 w-14 rounded-full bg-primary-container opacity-40 animate-ping"></span>
<div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-lg shadow-primary-container/30">
<span class="material-symbols-outlined text-[24px]">{{ $key === 'delivered' ? 'done_all' : ($key === 'ready' ? 'local_shipping' : 'inventory_2') }}</span>
</div>
</div>
@else
<div class="w-12 h-12 rounded-full {{ $state === 'done' ? 'bg-primary text-on-primary shadow-md shadow-primary/20' : 'bg-surface-container-high text-tertiary' }} flex items-center justify-center shrink-0 z-10">
<span class="material-symbols-outlined text-[22px]">{{ $state === 'done' ? 'check' : ($key === 'delivered' ? 'done_all' : ($key === 'ready' ? 'local_shipping' : 'radio_button_unchecked')) }}</span>
</div>
@endif
<div class="flex flex-col md:text-center pr-2 md:pr-0">
<span class="font-label-lg text-label-lg font-bold {{ $state === 'active' ? 'text-primary' : 'text-on-surface' }}">{{ $label }}</span>
<span class="font-label-sm text-label-sm {{ $state === 'active' ? 'text-secondary font-semibold' : 'text-on-surface-variant' }}">
@if($state === 'done')
{{ isset($history[$key]) ? dw_date($history[$key]->created_at, 'H:i') : 'تم' }}
@elseif($state === 'active')
جارٍ الآن
@else
في الانتظار
@endif
</span>
</div>
@if(! $loop->last)
<div class="hidden md:block absolute top-6 right-1/2 w-full h-[3px] {{ $i < $stepIndex ? 'bg-primary' : 'bg-surface-container-highest' }} -z-0"></div>
@endif
</div>
@endforeach
</div>
@endif
<!-- Live Notification Banner -->
<div class="bg-surface-container-low rounded-xl p-space-md flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary text-[20px]">verified_user</span>
<span>الحالة الحالية للطلب: {{ dw_status_label($order->status) }} — آخر تحديث {{ dw_date($order->updated_at, 'Y-m-d h:i A') }}.</span>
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
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $order->pharmacy->name }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">{{ trim(($order->pharmacy->address ?: $order->pharmacy->area) . '، ' . $order->pharmacy->city, '، ') ?: 'العنوان غير مسجل' }}</span>
<div class="flex items-center gap-1 mt-1 text-primary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">call</span>
<span dir="ltr">{{ $order->pharmacy->phone ?: '—' }}</span>
</div>
</div>
</div>
<div class="flex items-center gap-space-xs w-full sm:w-auto">
<a class="flex-1 sm:flex-initial h-10 px-space-md bg-primary text-on-primary hover:bg-secondary font-label-lg text-label-lg rounded-xl flex items-center justify-center gap-2 shadow-sm transition-all" href="tel:{{ $order->pharmacy->phone }}">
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
<span class="font-label-md text-label-md text-on-surface-variant">{{ $order->items->count() }} صنف</span>
</div>
<div class="flex flex-col gap-space-sm">
@forelse($order->items as $item)
<div class="flex flex-col sm:flex-row sm:items-center justify-between p-space-md bg-surface-container-low rounded-xl gap-space-md hover:bg-surface-container transition-all">
<div class="flex items-center gap-space-md min-w-0">
<div class="w-16 h-16 rounded-xl bg-surface-container-lowest p-1.5 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
<img class="w-full h-full object-contain rounded-lg" alt="{{ $item->medicine_name }}" src="{{ asset('assets/photo-placeholder.svg') }}"/>
</div>
<div class="flex flex-col min-w-0">
<div class="flex items-center gap-2 flex-wrap">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold truncate">{{ $item->medicine_name }}</span>
@if($item->medicine?->requires_prescription)
<span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">وصفة مقيدة</span>
@endif
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">سعر الوحدة: {{ dw_money($item->unit_price) }}</span>
<div class="flex items-center gap-4 mt-1 font-label-sm text-label-sm text-tertiary">
<span>الكمية: <strong class="text-on-surface font-bold">{{ $item->quantity }}</strong></span>
</div>
</div>
</div>
<div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center shrink-0 pt-2 sm:pt-0">
<span class="font-label-sm text-label-sm text-on-surface-variant sm:hidden">السعر الإجمالي</span>
<div class="flex flex-col items-end">
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ dw_money($item->line_total) }}</span>
</div>
</div>
</div>
@empty
<div class="p-space-md rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">لا توجد أصناف مسجلة في هذا الطلب.</div>
@endforelse
</div>
<!-- Dosage Instructions Alert -->
@if($order->notes)
<div class="flex items-start gap-space-sm p-space-md bg-surface-container rounded-xl">
<span class="material-symbols-outlined text-secondary text-[20px] shrink-0 mt-0.5">info</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">ملاحظات الطلب:</span>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0">{{ $order->notes }}</p>
</div>
</div>
@endif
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
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $order->recipient_name ?: auth()->user()->name }}</span>
<span class="font-body-md text-body-md text-on-surface-variant font-mono" dir="ltr">{{ $order->recipient_phone ?: auth()->user()->phone }}</span>
</div>
<div class="p-space-md bg-surface-container-low rounded-xl flex flex-col gap-space-xs">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md mb-1">
<span class="material-symbols-outlined text-[18px]">home_pin</span>
<span>{{ $order->fulfillment === 'delivery' ? 'عنوان التوصيل' : 'مكان الاستلام' }}</span>
</div>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $order->pharmacy->city ?: '—' }}</span>
<span class="font-body-md text-body-md text-on-surface-variant">{{ $order->fulfillment === 'delivery' ? ($order->recipient_address ?: 'لم يُسجل عنوان للتوصيل') : ('استلام من ' . $order->pharmacy->name) }}</span>
</div>
</div>
<!-- Location Map Preview with data-location -->
<div class="relative w-full h-44 rounded-xl overflow-hidden bg-surface-container-high" data-location="Al Malqa, Mansoura, Egypt" style="background-image: url('{{ asset('assets/photo-placeholder.svg') }}')">
<div class="absolute inset-0 bg-gradient-to-t from-on-background/70 via-transparent to-transparent flex items-end p-space-md">
<div class="flex items-center justify-between w-full text-on-tertiary">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-error">pin_drop</span>
<span class="font-label-lg text-label-lg font-bold">{{ $order->fulfillment === 'delivery' ? ('نقطة التوصيل: ' . ($order->recipient_address ?: $order->pharmacy->city)) : ('الاستلام من: ' . $order->pharmacy->name) }}</span>
</div>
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
<span>إجمالي قيمة الأدوية ({{ $order->items->count() }})</span>
<span>{{ dw_money($order->subtotal) }}</span>
</div>
<div class="flex items-center justify-between text-on-surface-variant">
<div class="flex items-center gap-1">
<span>رسوم التوصيل</span>
<span class="material-symbols-outlined text-[16px] text-tertiary">local_shipping</span>
</div>
<span>{{ dw_money($order->delivery_fee) }}</span>
</div>
<div class="h-px bg-surface-container-highest my-1"></div>
<div class="flex items-baseline justify-between pt-1">
<span class="font-headline-sm text-headline-sm text-on-surface font-extrabold">المبلغ الإجمالي</span>
<div class="flex items-baseline gap-1">
<span class="font-display-lg text-display-lg text-primary font-black">{{ number_format((float) $order->total, 2) }}</span>
<span class="font-label-lg text-label-lg text-primary font-bold">ج.م</span>
</div>
</div>
</div>
<div class="p-space-md bg-surface-container-low rounded-xl flex items-center justify-between mt-2">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-primary text-[24px]">{{ $order->payment_method === 'online' ? 'credit_card' : 'payments' }}</span>
</div>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">{{ $order->payment_method === 'online' ? 'دفع إلكتروني' : 'الدفع عند الاستلام' }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ $order->fulfillment === 'delivery' ? 'توصيل منزلي' : 'استلام من الصيدلية' }}</span>
</div>
</div>
<span class="flex items-center gap-1 px-2.5 py-1 rounded-full {{ dw_status_class($order->status) }} font-label-sm text-label-sm font-bold">
<span class="material-symbols-outlined text-[14px]">info</span>
<span>{{ dw_status_label($order->status) }}</span>
</span>
</div>
<!-- Quick Action Buttons -->
<div class="flex flex-col gap-space-sm mt-space-sm">
<button class="w-full h-12 bg-primary text-on-primary hover:bg-secondary rounded-xl font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 shadow-sm transition-all" onclick="window.print()">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>تحميل الفاتورة الضريبية (PDF)</span>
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
<p class="font-body-sm text-body-sm text-on-surface-variant">الطلب {{ dw_status_label($order->status) }} في {{ $order->pharmacy->name }}. تأكيد الإلغاء يرسل طلبك للصيدلية للمراجعة.</p>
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
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
