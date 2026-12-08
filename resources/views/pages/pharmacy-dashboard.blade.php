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
              كود المنشأة: NH-4902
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
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">840</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">صنف معتمد</span>
</div>
<span class="font-label-sm text-label-sm text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">trending_up</span> +12 هذا الشهر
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
<span class="font-display-lg text-display-lg text-secondary font-extrabold">3</span>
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
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">5</span>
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
<span class="font-display-lg text-display-lg text-on-surface font-extrabold">32</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">طلب مسلم</span>
</div>
<span class="font-label-sm text-label-sm text-emerald-800 bg-emerald-100/70 px-2.5 py-1 rounded-md font-semibold">
            100% نسبة الإنجاز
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
<!-- Order 1: ORD-9305 (New Action Required) -->
<div class="bg-surface-container-low rounded-xl p-5 hover:shadow-sm transition-all space-y-4" id="order-9305">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3">
<div class="flex items-center gap-3">
<span class="px-2.5 py-1 rounded-lg bg-surface-container-highest font-mono font-label-md text-label-md text-on-surface">
                    #ORD-9305
                  </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-label-sm font-label-sm bg-secondary-container text-on-secondary-container font-semibold animate-pulse">
<span class="material-symbols-outlined text-[14px]">fiber_new</span>
                    جديد بحاجة لقبول
                  </span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">schedule</span>
                  منذ 8 دقائق
                </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 py-1">
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">اسم المريض</span>
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-on-surface text-label-sm">
                      س
                    </div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">سارة محمد المنصور</span>
</div>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الدواء المطلوب والكمية</span>
<p class="font-body-sm text-body-sm text-on-surface font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[18px]">pill</span>
                    فيتامين د3 (50,000 وحدة)
                  </p>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الإجمالي &amp; الاستلام</span>
<div class="flex items-center justify-between md:justify-start md:gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold">64.00 ج.م</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">local_shipping</span>
                      توصيل منزلي
                    </span>
</div>
</div>
</div>
<div class="pt-3 flex flex-wrap items-center justify-end gap-2.5">
<button class="px-4 py-2 rounded-lg bg-surface-container text-error hover:bg-error-container hover:text-on-error-container font-label-md text-label-md transition-colors" onclick="rejectOrder('9305')" type="button">
                  رفض
                </button>
<button class="px-5 py-2 rounded-lg bg-primary-container text-on-primary hover:bg-primary font-label-md text-label-md transition-colors flex items-center gap-1.5 shadow-sm" onclick="acceptOrder('9305')" type="button">
<span class="material-symbols-outlined text-[18px]">check_circle</span>
                  قبول الطلب والبدء
                </button>
</div>
</div>
<!-- Order 2: ORD-9304 (In Preparation) -->
<div class="bg-surface-container-low rounded-xl p-5 hover:shadow-sm transition-all space-y-4" id="order-9304">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3">
<div class="flex items-center gap-3">
<span class="px-2.5 py-1 rounded-lg bg-surface-container-highest font-mono font-label-md text-label-md text-on-surface">
                    #ORD-9304
                  </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-label-sm font-label-sm bg-amber-100 text-amber-900 font-semibold">
<span class="material-symbols-outlined text-[14px]">precision_manufacturing</span>
                    قيد التجهيز
                  </span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">schedule</span>
                  منذ 24 دقيقة
                </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 py-1">
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">اسم المريض</span>
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-on-surface text-label-sm">
                      أ
                    </div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">أحمد عبد الله عبد الرحمن</span>
</div>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الدواء المطلوب والكمية</span>
<p class="font-body-sm text-body-sm text-on-surface font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[18px]">pill</span>
                    بنادول إكسترا 500 ملغ (2 علبة)
                  </p>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الإجمالي &amp; الاستلام</span>
<div class="flex items-center justify-between md:justify-start md:gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold">28.00 ج.م</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">store</span>
                      استلام من الصيدلية
                    </span>
</div>
</div>
</div>
<div class="pt-3 flex flex-wrap items-center justify-between gap-2.5">
<div class="flex items-center gap-2">
<span class="w-2 h-2 rounded-full bg-amber-500"></span>
<span class="font-body-sm text-body-sm text-on-surface-variant">جاهزية التغليف الطبي: 80%</span>
</div>
<div class="flex items-center gap-2">
<button class="px-4 py-2 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-colors" onclick="openOrderDetails('9304')" type="button">
                    عرض التفاصيل
                  </button>
<button class="px-4 py-2 rounded-lg bg-surface-container-highest text-on-surface hover:bg-primary-container hover:text-on-primary font-label-md text-label-md transition-colors flex items-center gap-1.5" onclick="updateOrderStatus('9304')" type="button">
<span class="material-symbols-outlined text-[18px]">verified</span>
                    تحديث الحالة (جاهز للاستلام)
                  </button>
</div>
</div>
</div>
<!-- Order 3: ORD-9281 (Delivered) -->
<div class="bg-surface-container-low/70 rounded-xl p-5 hover:shadow-sm transition-all space-y-4 opacity-90" id="order-9281">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3">
<div class="flex items-center gap-3">
<span class="px-2.5 py-1 rounded-lg bg-surface-container font-mono font-label-md text-label-md text-on-surface">
                    #ORD-9281
                  </span>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-label-sm font-label-sm bg-emerald-100 text-emerald-900 font-semibold">
<span class="material-symbols-outlined text-[14px]">done_all</span>
                    مكتمل وتم التوصيل
                  </span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">schedule</span>
                  اليوم، 11:20 ص
                </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 py-1">
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">اسم المريض</span>
<div class="flex items-center gap-2">
<div class="w-7 h-7 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-on-surface text-label-sm">
                      ف
                    </div>
<span class="font-label-lg text-label-lg text-on-surface font-bold">محمود عبد العزيز إبراهيم</span>
</div>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الدواء المطلوب والكمية</span>
<p class="font-body-sm text-body-sm text-on-surface font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[18px]">pill</span>
                    أوجمنتين 1 جم
                  </p>
</div>
<div class="space-y-0.5">
<span class="font-label-sm text-label-sm text-on-surface-variant">الإجمالي &amp; الاستلام</span>
<div class="flex items-center justify-between md:justify-start md:gap-3">
<span class="font-label-lg text-label-lg text-on-surface font-bold">66.70 ج.م</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded">
<span class="material-symbols-outlined text-[14px]">local_shipping</span>
                      توصيل منزلي
                    </span>
</div>
</div>
</div>
<div class="pt-2 flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant">
<span class="flex items-center gap-1 text-emerald-800">
<span class="material-symbols-outlined text-[16px]">check_circle</span>
                  تم التحقق من مطابقة الوصفة وصرفها بنجاح
                </span>
<button class="text-primary hover:underline font-label-md text-label-md" onclick="openOrderDetails('9281')" type="button">
                  عرض السجل والأرشفة
                </button>
</div>
</div>
</div>
</div>
<!-- Weekly Dispatch Visual Overview (Inline Chart) -->
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-6 sm:p-7 space-y-4">
<div class="flex items-center justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">معدل صرف وتجهيز الوصفات (خلال الأسبوع)</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">متوسط سرعة الصرف: 14 دقيقة لكل طلب</p>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-3 py-1 rounded-full">
              آخر 7 أيام
            </span>
</div>
<div class="pt-4">
<svg class="w-full h-36" fill="none" preserveaspectratio="none" viewbox="0 0 500 120">
<path class="fill-primary-fixed/25" d="M0 100 Q 80 80, 160 50 T 320 30 T 500 15 L 500 120 L 0 120 Z"></path>
<path class="stroke-primary-container" d="M0 100 Q 80 80, 160 50 T 320 30 T 500 15" fill="none" stroke-linecap="round" stroke-width="3"></path>
<circle class="fill-primary-container" cx="160" cy="50" r="4"></circle>
<circle class="fill-primary-container" cx="320" cy="30" r="4"></circle>
<circle class="fill-primary" cx="500" cy="15" r="5"></circle>
</svg>
<div class="flex justify-between text-label-sm font-label-sm text-on-surface-variant mt-2 px-1">
<span>السبت</span>
<span>الأحد</span>
<span>الإثنين</span>
<span>الثلاثاء</span>
<span>الأربعاء</span>
<span>الخميس</span>
<span class="text-primary font-bold">اليوم (الجمعة)</span>
</div>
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
<!-- Alert Item 1: Omeprazole -->
<div class="p-3.5 rounded-xl bg-surface-container-low space-y-3">
<div class="flex items-start justify-between">
<div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">أوميبرازول 20 ملغ</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">مضاد لحموضة المعدة</p>
</div>
<span class="px-2 py-0.5 rounded text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed font-bold">
                متبقي 4 علب
              </span>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span class="text-on-surface-variant">حد إعادة الطلب الأدنى (10 علب)</span>
<span class="text-secondary font-bold">40%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
<div class="h-full bg-secondary rounded-full" style="width: 40%"></div>
</div>
</div>
<div class="flex items-center justify-end">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm transition-colors" onclick="updateSingleStock('أوميبرازول 20 ملغ')" type="button">
                تحديث الكمية
              </button>
</div>
</div>
<!-- Alert Item 2: Panadol Extra -->
<div class="p-3.5 rounded-xl bg-surface-container-low space-y-3">
<div class="flex items-start justify-between">
<div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">بنادول إكسترا</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">مسكن للألم وخافض للحرارة</p>
</div>
<span class="px-2 py-0.5 rounded text-label-sm font-label-sm bg-amber-100 text-amber-900 font-bold">
                متبقي 6 علب
              </span>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span class="text-on-surface-variant">حد إعادة الطلب الأدنى (15 علبة)</span>
<span class="text-amber-800 font-bold">40%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
<div class="h-full bg-amber-500 rounded-full" style="width: 40%"></div>
</div>
</div>
<div class="flex items-center justify-end">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-highest text-on-surface hover:bg-primary-container hover:text-on-primary font-label-sm text-label-sm transition-colors" onclick="updateSingleStock('بنادول إكسترا')" type="button">
                تحديث الكمية
              </button>
</div>
</div>
<!-- Alert Item 3: Cofedex Syrup (Out of stock) -->
<div class="p-3.5 rounded-xl bg-secondary-fixed/30 space-y-3">
<div class="flex items-start justify-between">
<div>
<h4 class="font-label-lg text-label-lg text-on-surface font-bold">شراب كوفيديكس</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">مهدئ للسعال وطارد للبلغم</p>
</div>
<span class="px-2 py-0.5 rounded text-label-sm font-label-sm bg-secondary text-on-secondary font-bold">
                نفد المخزون (0)
              </span>
</div>
<div class="space-y-1">
<div class="flex justify-between text-label-sm font-label-sm">
<span class="text-secondary font-bold">نفد بالكامل من الرفوف</span>
<span class="text-secondary font-bold">0%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container-highest overflow-hidden">
<div class="h-full bg-secondary rounded-full" style="width: 0%"></div>
</div>
</div>
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-secondary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">error</span>
                يتطلب شحنة فورية
              </span>
<button class="px-3 py-1.5 rounded-lg bg-secondary text-on-secondary hover:bg-primary font-label-sm text-label-sm transition-colors shadow-sm" onclick="updateSingleStock('شراب كوفيديكس')" type="button">
                تحديث الكمية
              </button>
</div>
</div>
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
<img class="w-16 h-16 rounded-2xl object-cover shadow-sm bg-surface-container" data-alt="Professional Arabic female clinical pharmacist wearing white medical lab coat with stethoscope, smiling with confidence in modern bright pharmacy background" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAbbzdUqGckKUo5JtUu8YA_z_-2LYRGm1vOhqVZ5gu8AQ1C-45KY41kjZFkGBfwOMAlbMbRqlK5dy7oOVJ0YwdVQhKIVTRsBxc_sxua3v3q9k0kTvAmYwDaN2GBawi4RIIRMaMrhD6x9G7MWx0cZV0XCLB2uVuRicTInVSpkmm_Yle1AT5pYQuj3eJufWKaRtvDtYL4SjLHb9cedb-z5K3AgxjslLrEdG6TN3D7esIc"/>
<span class="absolute -bottom-1 -left-1 w-4 h-4 bg-emerald-500 rounded-full ring-2 ring-surface-container-lowest flex items-center justify-center text-white">
<span class="material-symbols-outlined text-[10px]">check</span>
</span>
</div>
<div class="space-y-0.5">
<h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">د. نورهان الشريف</h4>
<p class="font-body-sm text-body-sm text-primary font-semibold">صيدلي سريري معتمد (هيئة الدواء المصرية)</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">رخصة مهنية: #PH-98240-SA</p>
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-3 space-y-2 font-body-sm text-body-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span>فترة المناوبة:</span>
<span class="font-semibold text-on-surface">الفترة الصباحية (08:00 ص - 04:00 م)</span>
</div>
<div class="flex items-center justify-between">
<span>الوصفات المعتمدة اليوم:</span>
<span class="font-bold text-primary">28 وصفة</span>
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
<div class="w-full h-32 rounded-xl bg-cover bg-center overflow-hidden shadow-inner relative flex items-end p-3" data-location="Takhassusi Branch, Mansoura, Egypt" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCDR-_KiiMoxiwjxXMDqxwEjXuzF_sB3OWXhvhx6Wcya2sRgxfiIL4ordYJ3FaNkZJoYdIQ4PrJxosrVOJmnn2wOF56GfGbEyyOYt9Evjhlf3glyPOM8Zj11_E8izFs4U5W296oKo1aCR1YTyvbIVhxpXlIv6MrhErTkMg9_uw4j-GUGjPg6aYNNkkoQ6qQCeADaVU3PEv_eY6xTy7B8Jk1V6qfJ1FWvGBkoBiGbEYW')">
<div class="bg-surface-container-lowest/90 backdrop-blur-md px-3 py-1.5 rounded-lg text-label-sm font-label-sm text-on-surface flex items-center gap-1.5">
<span class="material-symbols-outlined text-primary text-[16px]">location_on</span>
              شارع عمر لطفي، المنصورة
            </div>
</div>
<div class="space-y-2.5 font-label-sm text-label-sm text-on-surface-variant">
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                مستودع الأدوية المبردة (2-8°C):
              </span>
<span class="font-bold text-on-surface">مطابق (4.2°C)</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-emerald-600">check_circle</span>
                الربط مع نظام :
              </span>
<span class="font-bold text-emerald-700">متصل ونشط</span>
</div>
<div class="flex items-center justify-between">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>
                مندوبو التوصيل المتوفرون:
              </span>
<span class="font-bold text-on-surface">4 مناديب متاحين الآن</span>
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
