@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary-fixed-dim":"#ffb4ab","inverse-primary":"#ffb4ab","error":"#ba1a1a","tertiary-fixed-dim":"#c8c6c5","on-secondary-fixed":"#410002","secondary-container":"#de2e2c","on-secondary-container":"#fffbff","surface-container-high":"#e8e8e9","inverse-on-surface":"#f0f1f2","on-tertiary-fixed-variant":"#474746","on-secondary":"#ffffff","outline":"#8f6f6c","surface":"#f9f9fa","on-error":"#ffffff","on-surface-variant":"#5b403d","on-primary-fixed-variant":"#93000b","on-surface":"#1a1c1d","secondary-fixed-dim":"#ffb4ab","surface-container-lowest":"#ffffff","on-background":"#1a1c1d","on-primary":"#ffffff","surface-bright":"#f9f9fa","on-tertiary":"#ffffff","background":"#f9f9fa","primary-fixed":"#ffdad6","on-tertiary-fixed":"#1c1b1b","surface-container":"#eeeeef","tertiary-fixed":"#e5e2e1","surface-container-highest":"#e2e2e3","on-secondary-fixed-variant":"#93000d","secondary":"#b90c17","primary-container":"#b91c1c","on-tertiary-container":"#dbd8d7","surface-variant":"#e2e2e3","surface-container-low":"#f3f3f4","inverse-surface":"#2f3132","secondary-fixed":"#ffdad6","on-error-container":"#93000a","outline-variant":"#e4beb9","primary":"#93000b","on-primary-fixed":"#410002","tertiary-container":"#5f5e5e","surface-tint":"#b91c1c","surface-dim":"#dadadb","on-primary-container":"#ffcdc7","tertiary":"#474646","error-container":"#ffdad6"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"gutter":"1.5rem","space-md":"1rem","margin":"3rem","space-lg":"1.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-xl":"2.5rem","margin-mobile":"1.25rem","space-sm":"0.5rem"},"fontFamily":{"label-sm":["Cairo"],"headline-sm":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"label-md":["Cairo"],"body-sm":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"display-lg":["Cairo"],"headline-lg-mobile":["Cairo"],"label-lg":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}]}}}}</script>
@endpush

@section('content')
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 w-full px-gutter flex items-center justify-between gap-space-lg"><div class="flex items-center gap-space-lg shrink-0"><div class="flex items-center gap-space-sm"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">دوائي</span><span class="font-label-sm text-label-sm text-primary-container font-semibold -mt-space-xs">بوابة الصيدليات المعتمدة</span></div></div><nav class="hidden xl:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-lg shadow-sm"><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-dashboard" href="/pharmacy/dashboard">لوحة التحكم</a><a aria-current="page" class="px-space-md py-space-sm transition-all bg-primary-container text-on-primary font-bold rounded-lg shadow-sm" data-path="medications-and-inventory" href="/pharmacy/inventory">الأدوية والمخزون</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="patient-orders" href="/pharmacy/orders">طلبات المرضى</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-reports" href="/pharmacy/reports">التقارير</a><a class="px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all" data-path="pharmacy-profile" href="/pharmacy/dashboard">بيانات الصيدلية</a></nav></div><div class="flex items-center gap-space-md shrink-0"><button aria-label="التنبيهات الطبية والمخزون" class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors" type="button"><span class="material-symbols-outlined text-[24px]">notifications</span><span class="absolute top-2 left-2 w-2.5 h-2.5 bg-primary-container rounded-full ring-2 ring-surface-container-lowest"></span></button><div class="hidden sm:flex items-center gap-space-sm bg-surface-container-low px-space-md py-space-xs rounded-xl"><div class="w-2.5 h-2.5 rounded-full bg-emerald-600 animate-pulse"></div><div class="flex flex-col text-right"><span class="font-label-md text-label-md text-on-surface font-semibold">صيدلية {{ auth()->user()->pharmacy->name ?? auth()->user()->name }}</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">متصل بالمنظومة</span></div></div><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><a aria-label="تسجيل الخروج" class="flex items-center gap-space-xs px-space-md py-space-sm rounded-lg font-label-md text-label-md text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="pharmacy-login" href="/pharmacy/dashboard"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden md:inline font-semibold">تسجيل الخروج</span></a></div></div></header><main class="w-full pt-20 bg-background min-h-screen"><div class="flex flex-col w-full">
<!-- Subtle Ambient Glow & Header Section -->
<section class="relative w-full px-gutter py-space-xl overflow-hidden">
<div class="absolute -top-24 -right-24 w-96 h-96 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-12 left-10 w-72 h-72 bg-secondary-fixed/15 rounded-full blur-2xl pointer-events-none"></div>
<div class="relative z-10 max-w-7xl mx-auto flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="flex items-center gap-space-xs">
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm">
            منصة دوائي • متوافق مع هيئة الدواء المصرية
          </span>
<span class="text-tertiary font-label-sm text-label-sm">مستودع الأدوية المركزي</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">
          إدارة الأدوية والمخزون الصيدلاني
        </h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
          مراقبة المخزون اللحظي، التسعير المعتمد من هيئة الدواء المصرية، والتحكم الفوري في توفر الأصناف للأطباء والمرضى.
        </p>
</div>
<!-- Quick Action Buttons -->
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<button class="group flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-lowest text-on-surface rounded-xl shadow-sm hover:shadow-md hover:bg-surface-container transition-all" id="openImportModal" type="button">
<span class="material-symbols-outlined text-tertiary group-hover:text-primary transition-colors text-[20px]">upload_file</span>
<span class="font-label-lg text-label-lg">استيراد ملف المخزون (Excel/CSV)</span>
</button>
<button class="flex items-center gap-space-xs px-space-lg py-space-sm bg-primary-container text-on-primary rounded-xl shadow-md hover:bg-primary transition-all shadow-primary-container/20" id="openAddMedicineModal" type="button">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
<span class="font-label-lg text-label-lg font-bold">+ إضافة دواء جديد للمخزون</span>
</button>
</div>
</div>
</section>
<!-- Stock Telemetry Metric Cards -->
<section class="w-full px-gutter pb-space-lg">
<div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">إجمالي الأصناف المسجلة</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-lg text-headline-lg font-bold text-on-surface">1,428</span>
<span class="font-label-sm text-label-sm text-emerald-700 font-semibold">+12 صنف هذا الأسبوع</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">inventory_2</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">أصناف تتطلب وصفة طبية</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-lg text-headline-lg font-bold text-primary">384</span>
<span class="font-label-sm text-label-sm text-tertiary">مقيدة بالرقم الوطني</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed-variant">
<span class="material-symbols-outlined text-[26px]">prescriptions</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">تنبيهات انخفاض المخزون</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-lg text-headline-lg font-bold text-amber-600">9</span>
<span class="font-label-sm text-label-sm text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full">أقل من 5 علب</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700">
<span class="material-symbols-outlined text-[26px]">warning</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">الأصناف النافدة تماماً</span>
<div class="flex items-baseline gap-space-xs mt-space-xs">
<span class="font-headline-lg text-headline-lg font-bold text-error">3</span>
<span class="font-label-sm text-label-sm text-error bg-error-container/40 px-2 py-0.5 rounded-full">يتطلب إعادة طلب</span>
</div>
</div>
<div class="w-12 h-12 rounded-xl bg-error-container flex items-center justify-center text-error">
<span class="material-symbols-outlined text-[26px]">production_quantity_limits</span>
</div>
</div>
</div>
</section>
<!-- Filter & Controls Section -->
<section class="w-full px-gutter pb-space-lg">
<div class="max-w-7xl mx-auto bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col gap-space-md">
<!-- Top Search & Quick Selector -->
<div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">
<!-- Search Bar with Instant Icon -->
<div class="relative flex-1">
<span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-[22px] pointer-events-none">search</span>
<input class="w-full pr-12 pl-10 py-3 bg-surface-container-low rounded-xl text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container transition-all" id="searchInput" placeholder="ابحث بالاسم التجاري، الاسم العلمي، أو الباركود (مثال: Augmentin، باراسيتامول)..." type="text"/>
<button class="hidden absolute left-3 top-1/2 -translate-y-1/2 text-tertiary hover:text-on-surface text-[18px]" id="clearSearch">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Filter Dropdown & Status Filter -->
<div class="flex flex-wrap items-center gap-space-sm shrink-0">
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-2.5 rounded-xl">
<span class="material-symbols-outlined text-tertiary text-[20px]">filter_alt</span>
<label class="font-label-sm text-label-sm text-on-surface-variant" for="statusFilter">حالة التوفر:</label>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer" id="statusFilter">
<option value="all">جميع الحالات</option>
<option value="available">متوفر بالمستودع</option>
<option value="low">منخفض المخزون</option>
<option value="out">غير متوفر (نافد)</option>
<option value="rx">يتطلب وصفة إلزامية</option>
</select>
</div>
<div class="flex items-center gap-space-xs bg-surface-container-low px-space-md py-2.5 rounded-xl">
<span class="material-symbols-outlined text-tertiary text-[20px]">sort</span>
<label class="font-label-sm text-label-sm text-on-surface-variant" for="sortFilter">الترتيب:</label>
<select class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer" id="sortFilter">
<option value="name">أبجدياً (أ - ي)</option>
<option value="qty-asc">الكمية: الأقل أولاً</option>
<option value="qty-desc">الكمية: الأكثر أولاً</option>
<option value="price-desc">الأعلى سعراً</option>
</select>
</div>
</div>
</div>
<!-- Category Filter Tabs -->
<div class="flex items-center gap-space-xs overflow-x-auto pb-1 text-on-surface">
<button class="category-tab active-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-primary-container text-on-primary font-bold shadow-sm transition-all whitespace-nowrap" data-category="all">
          الكل (6)
        </button>
<button class="category-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all whitespace-nowrap" data-category="antibiotic">
          مضادات حيوية
        </button>
<button class="category-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all whitespace-nowrap" data-category="pain">
          مسكنات وخافضات حرارة
        </button>
<button class="category-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all whitespace-nowrap" data-category="chronic">
          أدوية الجهاز الهضمي والمزمنة
        </button>
<button class="category-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all whitespace-nowrap" data-category="vitamins">
          فيتامينات ومكملات غذائية
        </button>
<button class="category-tab px-space-md py-2 rounded-xl font-label-md text-label-md bg-surface-container-low text-on-surface-variant hover:bg-surface-container transition-all whitespace-nowrap" data-category="respiratory">
          أدوية الحساسية والسعال
        </button>
</div>
</div>
</section>
<!-- Inventory Main Table Section -->
<section class="w-full px-gutter pb-space-xl">
<div class="max-w-7xl mx-auto bg-surface-container-lowest rounded-2xl shadow-sm overflow-hidden">
<!-- Table Header & Live Results Count -->
<div class="p-space-lg flex items-center justify-between bg-surface-container-low/50">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface">سجل الأصناف الطبية</span>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm" id="resultsCount">
            عرض 6 من أصل 6 أدوية
          </span>
</div>
<div class="flex items-center gap-space-xs text-tertiary font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
<span>مزامنة مباشرة مع سحابة هيئة الدواء المصرية</span>
</div>
</div>
<!-- Responsive Table Container -->
<div class="overflow-x-auto">
<table class="w-full text-right" id="inventoryTable">
<thead class="bg-surface-container text-on-surface-variant font-label-md text-label-md select-none">
<tr>
<th class="py-space-md px-space-lg font-semibold" scope="col">الصنف الدوائي</th>
<th class="py-space-md px-space-md font-semibold" scope="col">الباركود / الكود</th>
<th class="py-space-md px-space-md font-semibold" scope="col">الشكل والتركيز</th>
<th class="py-space-md px-space-md font-semibold" scope="col">السعر الرسمي (ج.م)</th>
<th class="py-space-md px-space-md font-semibold" scope="col">المخزون المتاح</th>
<th class="py-space-md px-space-md font-semibold" scope="col">حالة التوفر</th>
<th class="py-space-md px-space-md font-semibold" scope="col">تصنيف الصرف</th>
<th class="py-space-md px-space-lg text-center font-semibold" scope="col">إجراءات</th>
</tr>
</thead>
<tbody class="font-body-sm text-body-sm text-on-surface">
<!-- Item 1: Augmentin 1g -->
@forelse($stocks as $stock)
<tr class="border-t border-outline-variant/40">
<td class="p-4 font-label-lg text-label-lg text-on-surface">{{ $stock->medicine->name_ar }}<div class="font-label-sm text-label-sm text-on-surface-variant" dir="ltr">{{ $stock->medicine->name_en }}</div></td>
<td class="p-4 font-body-sm text-body-sm text-on-surface-variant">{{ $stock->medicine->category }}</td>
<td class="p-4">
<form method="POST" action="{{ route('pharmacy.inventory.update', $stock) }}" class="flex items-center gap-2">
@csrf
@method('PUT')
<input class="w-24 px-2 py-1 rounded-lg bg-surface-container-low font-body-sm" name="price" type="number" step="0.01" min="0" value="{{ number_format((float) $stock->price, 2, '.', '') }}">
<input class="w-20 px-2 py-1 rounded-lg bg-surface-container-low font-body-sm" name="quantity" type="number" min="0" value="{{ $stock->quantity }}">
<button class="px-3 py-1 rounded-lg bg-primary-container text-on-primary font-label-sm" type="submit">حفظ</button>
</form>
</td>
<td class="p-4 font-body-sm text-body-sm">{{ $stock->quantity }}</td>
<td class="p-4">
@php($state = $stock->statusKey())
<span class="px-2 py-1 rounded-full font-label-sm text-label-sm {{ $state === 'out' ? 'bg-rose-50 text-rose-700' : ($state === 'low' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700') }}">{{ $state === 'out' ? 'غير متوفر' : ($state === 'low' ? 'منخفض المخزون' : 'متوفر') }}</span>
</td>
<td class="p-4 font-label-sm text-label-sm text-on-surface-variant">{{ $stock->medicine->requires_prescription ? 'وصفة إلزامية' : 'بدون وصفة' }}</td>
</tr>
@empty
<tr><td class="p-6 text-center font-body-md text-on-surface-variant" colspan="6">لا توجد أصناف مطابقة.</td></tr>
@endforelse
>
</tbody>
</table>
</div>
<!-- Table Empty State (Hidden by default) -->
<div class="hidden p-space-xl flex-col items-center justify-center text-center" id="tableEmptyState">
<div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-tertiary mb-space-sm">
<span class="material-symbols-outlined text-[32px]">inventory</span>
</div>
<h4 class="font-headline-sm text-headline-sm font-bold text-on-surface">لا توجد أدوية مطابقة لمعايير البحث</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1 max-w-sm">
          يرجى التحقق من صحة الكلمة المفتاحية، أو إعادة تعيين الفلاتر لعرض قائمة الأدوية المسجلة.
        </p>
<button class="mt-space-md px-space-md py-space-sm bg-primary text-on-primary rounded-xl font-label-md text-label-md font-semibold hover:bg-primary-container transition-all" id="resetFiltersBtn" type="button">
          إعادة ضبط الفلاتر
        </button>
</div>
<!-- Table Pagination and Bottom Actions -->
<div class="p-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md bg-surface-container-lowest">
<div class="flex items-center gap-space-sm text-tertiary font-body-sm text-body-sm">
<span>إظهار</span>
<select class="bg-surface-container-low px-2 py-1 rounded-lg text-on-surface font-label-md text-label-md focus:outline-none">
<option>10 أصناف</option>
<option selected="">25 صنف</option>
<option>50 صنف</option>
</select>
<span>لكل صفحة</span>
</div>
<div class="flex items-center gap-space-xs">
<button class="p-2 rounded-lg bg-surface-container-low text-tertiary disabled:opacity-50" disabled="" type="button">
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
<span class="px-space-md py-1 rounded-lg bg-primary text-on-primary font-label-md text-label-md font-bold">1</span>
<button class="p-2 rounded-lg bg-surface-container-low text-tertiary hover:bg-surface-container hover:text-on-surface transition-colors" type="button">
<span class="material-symbols-outlined text-[20px]">arrow_back</span>
</button>
</div>
</div>
</div>
</section>
<!-- Interactive Modal: Quick Edit Medication Price & Stock -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm hidden transition-opacity duration-200" id="quickEditModal">
<div class="w-full max-w-lg bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden transform transition-all scale-95 opacity-0 duration-200" id="quickEditContainer">
<!-- Modal Header -->
<div class="px-space-lg py-space-md bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">tune</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface" id="modalMedTitle">تعديل سريع للمخزون</h3>
<p class="font-label-sm text-label-sm text-tertiary" id="modalMedSubtitle">تحديث فوري للسعر المعتمد والكمية الحالية</p>
</div>
</div>
<button class="w-8 h-8 rounded-full flex items-center justify-center text-tertiary hover:bg-surface-container-high hover:text-on-surface transition-colors" id="closeQuickEdit" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Modal Body Form -->
<form class="p-space-lg flex flex-col gap-space-md" id="quickEditForm">
<input id="editRowId" type="hidden" value=""/>
<div class="bg-surface-container-low p-space-md rounded-xl flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الحد الأقصى للتسعيرة الرسمية (هيئة الدواء المصرية)</span>
<span class="font-headline-sm text-[16px] font-bold text-on-surface mt-0.5" id="modalSfdaLimit">--</span>
</div>
<span class="material-symbols-outlined text-emerald-700 text-[24px]">verified</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface" for="editPrice">سعر البيع للصيدلية (ج.م)*</label>
<div class="relative">
<input class="w-full px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-headline-sm text-[16px] font-bold focus:outline-none focus:ring-2 focus:ring-primary-container" id="editPrice" required="" step="0.01" type="number"/>
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-tertiary font-label-sm text-label-sm">ج.م</span>
</div>
<span class="font-label-sm text-[11px] text-tertiary">شامل ضريبة القيمة المضافة إن وجدت</span>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface" for="editStock">الكمية بالمستودع (علبة)*</label>
<div class="relative">
<input class="w-full px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-headline-sm text-[16px] font-bold focus:outline-none focus:ring-2 focus:ring-primary-container" id="editStock" min="0" required="" type="number"/>
<span class="absolute left-3 top-1/2 -translate-y-1/2 text-tertiary font-label-sm text-label-sm">علبة</span>
</div>
<span class="font-label-sm text-[11px] text-tertiary">0 يعني غير متوفر حالياً</span>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">حالة التوفر المعروضة للجمهور</label>
<div class="grid grid-cols-3 gap-space-xs">
<label class="flex items-center gap-space-xs p-2.5 rounded-xl bg-surface-container-low cursor-pointer border border-transparent hover:bg-surface-container transition-all">
<input checked="" class="accent-primary" name="stockAvailability" type="radio" value="available"/>
<span class="font-label-sm text-label-sm font-medium text-on-surface">متوفر</span>
</label>
<label class="flex items-center gap-space-xs p-2.5 rounded-xl bg-surface-container-low cursor-pointer border border-transparent hover:bg-surface-container transition-all">
<input class="accent-primary" name="stockAvailability" type="radio" value="low"/>
<span class="font-label-sm text-label-sm font-medium text-on-surface">منخفض</span>
</label>
<label class="flex items-center gap-space-xs p-2.5 rounded-xl bg-surface-container-low cursor-pointer border border-transparent hover:bg-surface-container transition-all">
<input class="accent-primary" name="stockAvailability" type="radio" value="out"/>
<span class="font-label-sm text-label-sm font-medium text-on-surface">نافد</span>
</label>
</div>
</div>
<!-- Footer Buttons -->
<div class="flex items-center justify-end gap-space-sm pt-space-sm">
<button class="px-space-md py-space-sm rounded-xl font-label-md text-label-md text-on-surface hover:bg-surface-container transition-colors" id="cancelQuickEdit" type="button">
            إلغاء الأمر
          </button>
<button class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-sm hover:bg-primary transition-all" type="submit">
            حفظ التغييرات والمزامنة
          </button>
</div>
</form>
</div>
</div>
<!-- Interactive Modal: Add New Medication to Inventory -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm hidden transition-opacity duration-200" id="addMedModal">
<div class="w-full max-w-xl bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden transform transition-all scale-95 opacity-0 duration-200" id="addMedContainer">
<div class="px-space-lg py-space-md bg-surface-container flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-9 h-9 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[20px]">add_circle</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">إضافة دواء جديد إلى المخزون</h3>
<p class="font-label-sm text-label-sm text-tertiary">ربط الصنف الدوائي المعتمد بقاعدة بيانات الصيدلية</p>
</div>
</div>
<button class="w-8 h-8 rounded-full flex items-center justify-center text-tertiary hover:bg-surface-container-high hover:text-on-surface transition-colors" id="closeAddMedModal" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<form class="p-space-lg flex flex-col gap-space-md max-h-[819px] overflow-y-auto" id="addMedForm">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">الباركود الدولي (GTIN / هيئة الدواء المصرية Barcode)*</label>
<div class="flex gap-space-xs">
<input class="flex-1 px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-mono text-body-sm focus:outline-none focus:ring-2 focus:ring-primary-container" id="newBarcode" placeholder="628XXXXXXXXXX" required="" type="text"/>
<button class="px-space-md py-2 bg-surface-container text-primary rounded-xl font-label-md text-label-md font-semibold hover:bg-primary-fixed transition-colors flex items-center gap-1" type="button">
<span class="material-symbols-outlined text-[18px]">barcode_scanner</span>
<span>مسح</span>
</button>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">الاسم التجاري (عربي)*</label>
<input class="px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-body-sm focus:outline-none focus:ring-2 focus:ring-primary-container" id="newNameAr" placeholder="مثال: فنتولين بخاخ" required="" type="text"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">الاسم العلمي (إنجليزي)*</label>
<input class="px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-body-sm focus:outline-none focus:ring-2 focus:ring-primary-container dir-ltr text-right" id="newNameEn" placeholder="e.g. Ventolin (Salbutamol)" required="" type="text"/>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">التصنيف الطبي*</label>
<select class="px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-label-md focus:outline-none" id="newCategory">
<option value="antibiotic">مضاد حيوي</option>
<option value="pain">مسكنات</option>
<option value="chronic">أمراض مزمنة / هضمي</option>
<option value="vitamins">فيتامينات</option>
<option value="respiratory">جهاز تنفسي وحساسية</option>
</select>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">السعر الرسمي (ج.م)*</label>
<input class="px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-headline-sm text-[16px] font-bold focus:outline-none focus:ring-2 focus:ring-primary-container" id="newPrice" min="1" placeholder="25.00" required="" step="0.01" type="number"/>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">الكمية الأولية*</label>
<input class="px-3 py-2.5 bg-surface-container-low rounded-xl text-on-surface font-headline-sm text-[16px] font-bold focus:outline-none focus:ring-2 focus:ring-primary-container" id="newStock" min="0" placeholder="10" required="" type="number"/>
</div>
</div>
<div class="flex flex-col gap-1">
<label class="font-label-sm text-label-sm font-semibold text-on-surface">اشتراط الوصفة الطبية</label>
<div class="flex items-center gap-space-lg p-space-sm bg-surface-container-low rounded-xl">
<label class="flex items-center gap-space-xs cursor-pointer">
<input checked="" class="accent-primary" name="newRxType" type="radio" value="otc"/>
<span class="font-label-md text-label-md text-on-surface">بدون وصفة طبية (OTC)</span>
</label>
<label class="flex items-center gap-space-xs cursor-pointer">
<input class="accent-primary" name="newRxType" type="radio" value="rx"/>
<span class="font-label-md text-label-md text-on-surface font-bold text-primary">وصفة إلزامية مقيدة</span>
</label>
</div>
</div>
<div class="flex items-center justify-end gap-space-sm pt-space-sm">
<button class="px-space-md py-space-sm rounded-xl font-label-md text-label-md text-on-surface hover:bg-surface-container transition-colors" id="cancelAddMed" type="button">
            إلغاء
          </button>
<button class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-bold shadow-sm hover:bg-primary transition-all" type="submit">
            إضافة الدواء للمنظومة
          </button>
</div>
</form>
</div>
</div>
<!-- Interactive Modal: Import Inventory File (CSV / Excel) -->
<div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/40 backdrop-blur-sm hidden transition-opacity duration-200" id="importModal">
<div class="w-full max-w-md bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden transform transition-all scale-95 opacity-0 duration-200" id="importContainer">
<div class="px-space-lg py-space-md bg-surface-container flex items-center justify-between">
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface">استيراد مخزون مجمّع</h3>
<button class="w-8 h-8 rounded-full flex items-center justify-center text-tertiary hover:bg-surface-container-high hover:text-on-surface transition-colors" id="closeImportModal" type="button">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<div class="p-space-lg flex flex-col gap-space-md">
<div class="p-space-lg rounded-2xl bg-surface-container-low flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-container transition-colors">
<span class="material-symbols-outlined text-primary-container text-[40px] mb-space-xs">cloud_upload</span>
<span class="font-headline-sm text-[16px] font-bold text-on-surface">انقر لاختيار ملف أو اسحبه هنا</span>
<span class="font-label-sm text-label-sm text-tertiary mt-1">يدعم ملفات بصيغة CSV، XLSX بحد أقصى 20 ميجابايت</span>
</div>
<div class="p-space-md bg-surface-container rounded-xl flex items-center justify-between text-on-surface font-label-sm text-label-sm">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-tertiary text-[18px]">description</span>
<span>نموذج جدول الإكسل المعتمد من دوائي</span>
</div>
<a class="text-primary hover:underline font-bold" href="/pharmacy/dashboard">تحميل القالب</a>
</div>
<div class="flex items-center justify-end gap-space-sm">
<button class="px-space-md py-space-sm rounded-xl font-label-md text-label-md text-on-surface hover:bg-surface-container transition-colors" id="cancelImport" type="button">
            إغلاق
          </button>
<button class="px-space-lg py-space-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md font-bold hover:bg-primary transition-all" id="confirmImport" type="button">
            بدء المعالجة والاستيراد
          </button>
</div>
</div>
</div>
</div>
<!-- Notification Toast -->
<div class="fixed bottom-6 left-6 z-50 flex items-center gap-space-sm px-space-lg py-space-md rounded-2xl bg-inverse-surface text-inverse-on-surface shadow-2xl transition-all duration-300 opacity-0 translate-y-8 pointer-events-none" id="toastNotification">
<span class="material-symbols-outlined text-emerald-400 text-[22px]" id="toastIcon">check_circle</span>
<span class="font-label-lg text-label-lg" id="toastMessage">تم التحديث بنجاح</span>
</div>
</div>
<script>
  (function initPharmacyInventory() {
    const searchInput = document.getElementById('searchInput');
    const clearSearch = document.getElementById('clearSearch');
    const statusFilter = document.getElementById('statusFilter');
    const sortFilter = document.getElementById('sortFilter');
    const categoryTabs = document.querySelectorAll('.category-tab');
    const rows = Array.from(document.querySelectorAll('.medication-row'));
    const resultsCount = document.getElementById('resultsCount');
    const tableEmptyState = document.getElementById('tableEmptyState');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    let currentCategory = 'all';

    // Toast helper
    const toast = document.getElementById('toastNotification');
    const toastMsg = document.getElementById('toastMessage');
    const toastIcon = document.getElementById('toastIcon');

    function showToast(message, isError = false) {
      toastMsg.textContent = message;
      toastIcon.textContent = isError ? 'error' : 'check_circle';
      toastIcon.className = isError ? 'material-symbols-outlined text-error text-[22px]' : 'material-symbols-outlined text-emerald-400 text-[22px]';
      toast.classList.remove('opacity-0', 'translate-y-8', 'pointer-events-none');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-8', 'pointer-events-none');
      }, 3500);
    }

    // Filter Logic
    function applyFilters() {
      const query = (searchInput.value || '').trim().toLowerCase();
      const status = statusFilter.value;

      if (query.length > 0) {
        clearSearch.classList.remove('hidden');
      } else {
        clearSearch.classList.add('hidden');
      }

      let visibleCount = 0;

      rows.forEach(row => {
        const nameAr = row.getAttribute('data-name-ar').toLowerCase();
        const nameEn = row.getAttribute('data-name-en').toLowerCase();
        const barcode = (row.querySelector('td:nth-child(2)')?.textContent || '').trim();
        const rowCategory = row.getAttribute('data-category');
        const rowStatus = row.getAttribute('data-status');
        const isRx = row.getAttribute('data-rx') === 'true';

        // Search match
        const matchesQuery = !query || nameAr.includes(query) || nameEn.includes(query) || barcode.includes(query);

        // Category match
        const matchesCategory = (currentCategory === 'all') || (rowCategory === currentCategory);

        // Status match
        let matchesStatus = true;
        if (status === 'available') matchesStatus = rowStatus === 'available';
        else if (status === 'low') matchesStatus = rowStatus === 'low';
        else if (status === 'out') matchesStatus = rowStatus === 'out';
        else if (status === 'rx') matchesStatus = isRx;

        if (matchesQuery && matchesCategory && matchesStatus) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      // Update counter and empty state
      resultsCount.textContent = `عرض ${visibleCount} من أصل ${rows.length} أدوية`;
      if (visibleCount === 0) {
        tableEmptyState.classList.remove('hidden');
      } else {
        tableEmptyState.classList.add('hidden');
      }
    }

    // Search events
    searchInput.addEventListener('input', applyFilters);
    clearSearch.addEventListener('click', () => {
      searchInput.value = '';
      applyFilters();
    });

    statusFilter.addEventListener('change', applyFilters);

    // Sorting
    sortFilter.addEventListener('change', (e) => {
      const mode = e.target.value;
      const tbody = document.querySelector('#inventoryTable tbody');
      const sortedRows = [...rows].sort((a, b) => {
        if (mode === 'name') {
          return a.getAttribute('data-name-ar').localeCompare(b.getAttribute('data-name-ar'), 'ar');
        } else if (mode === 'qty-asc') {
          return parseInt(a.getAttribute('data-stock'), 10) - parseInt(b.getAttribute('data-stock'), 10);
        } else if (mode === 'qty-desc') {
          return parseInt(b.getAttribute('data-stock'), 10) - parseInt(a.getAttribute('data-stock'), 10);
        } else if (mode === 'price-desc') {
          return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
        }
        return 0;
      });

      sortedRows.forEach(r => tbody.appendChild(r));
      showToast('تم ترتيب جدول المخزون');
    });

    // Category Tabs click
    categoryTabs.forEach(tab => {
      tab.addEventListener('click', () => {
        categoryTabs.forEach(t => {
          t.classList.remove('bg-primary-container', 'text-on-primary', 'font-bold', 'shadow-sm');
          t.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        });
        tab.classList.add('bg-primary-container', 'text-on-primary', 'font-bold', 'shadow-sm');
        tab.classList.remove('bg-surface-container-low', 'text-on-surface-variant');

        currentCategory = tab.getAttribute('data-category');
        applyFilters();
      });
    });

    resetFiltersBtn.addEventListener('click', () => {
      searchInput.value = '';
      statusFilter.value = 'all';
      currentCategory = 'all';
      categoryTabs.forEach((t, i) => {
        if (i === 0) {
          t.classList.add('bg-primary-container', 'text-on-primary', 'font-bold');
          t.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
        } else {
          t.classList.remove('bg-primary-container', 'text-on-primary', 'font-bold');
          t.classList.add('bg-surface-container-low', 'text-on-surface-variant');
        }
      });
      applyFilters();
    });

    // Quick Edit Modal Handling
    const quickModal = document.getElementById('quickEditModal');
    const quickContainer = document.getElementById('quickEditContainer');
    const closeQuickEdit = document.getElementById('closeQuickEdit');
    const cancelQuickEdit = document.getElementById('cancelQuickEdit');
    const quickForm = document.getElementById('quickEditForm');

    let activeRow = null;

    function openModal(modal, container) {
      modal.classList.remove('hidden');
      setTimeout(() => {
        container.classList.remove('scale-95', 'opacity-0');
        container.classList.add('scale-100', 'opacity-100');
      }, 10);
    }

    function closeModal(modal, container) {
      container.classList.remove('scale-100', 'opacity-100');
      container.classList.add('scale-95', 'opacity-0');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 200);
    }

    // Attach Quick Edit button events
    document.querySelectorAll('.btn-quick-edit').forEach(btn => {
      btn.addEventListener('click', (e) => {
        activeRow = e.target.closest('.medication-row');
        if (!activeRow) return;

        const nameAr = activeRow.getAttribute('data-name-ar');
        const price = activeRow.getAttribute('data-price');
        const stock = activeRow.getAttribute('data-stock');
        const status = activeRow.getAttribute('data-status');

        document.getElementById('modalMedTitle').textContent = `تعديل مخزون: ${nameAr}`;
        document.getElementById('modalSfdaLimit').textContent = `${(parseFloat(price) * 1.15).toFixed(2)} ج.م كحد أعلى`;
        document.getElementById('editPrice').value = price;
        document.getElementById('editStock').value = stock;

        const radio = quickForm.querySelector(`input[name="stockAvailability"][value="${status}"]`);
        if (radio) radio.checked = true;

        openModal(quickModal, quickContainer);
      });
    });

    closeQuickEdit.addEventListener('click', () => closeModal(quickModal, quickContainer));
    cancelQuickEdit.addEventListener('click', () => closeModal(quickModal, quickContainer));

    quickForm.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!activeRow) return;

      const newPrice = parseFloat(document.getElementById('editPrice').value).toFixed(2);
      const newStock = parseInt(document.getElementById('editStock').value, 10);
      const newStatus = quickForm.querySelector('input[name="stockAvailability"]:checked').value;

      activeRow.setAttribute('data-price', newPrice);
      activeRow.setAttribute('data-stock', newStock);
      activeRow.setAttribute('data-status', newStatus);

      activeRow.querySelector('.item-price').textContent = newPrice;
      const stockSpan = activeRow.querySelector('.item-stock');
      stockSpan.textContent = newStock;

      if (newStock === 0) {
        stockSpan.className = 'font-headline-sm text-[16px] font-bold text-error item-stock';
      } else if (newStock <= 4) {
        stockSpan.className = 'font-headline-sm text-[16px] font-bold text-amber-700 item-stock';
      } else {
        stockSpan.className = 'font-headline-sm text-[16px] font-bold text-on-surface item-stock';
      }

      closeModal(quickModal, quickContainer);
      showToast('تم حفظ التعديل ومزامنته مع بوابة الصيدلية بنجاح');
      applyFilters();
    });

    // Toggle row active state
    document.querySelectorAll('.btn-toggle-status').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const row = e.target.closest('.medication-row');
        if (!row) return;
        const isPaused = row.classList.toggle('opacity-50');
        showToast(isPaused ? 'تم إيقاف تداول الدواء مؤقتاً في الصيدلية' : 'تم استئناف توفر الدواء للمرضى');
      });
    });

    // Delete row
    document.querySelectorAll('.btn-delete-row').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const row = e.target.closest('.medication-row');
        if (row && confirm('هل أنت متأكد من رغبتك في حذف هذا الصنف من المستودع النشط؟')) {
          row.remove();
          const idx = rows.indexOf(row);
          if (idx > -1) rows.splice(idx, 1);
          applyFilters();
          showToast('تم حذف الصنف الدوائي من المستودع بنجاح');
        }
      });
    });

    // Add New Medication Modal Handling
    const addModal = document.getElementById('addMedModal');
    const addContainer = document.getElementById('addMedContainer');
    const openAddBtn = document.getElementById('openAddMedicineModal');
    const closeAddBtn = document.getElementById('closeAddMedModal');
    const cancelAddBtn = document.getElementById('cancelAddMed');
    const addForm = document.getElementById('addMedForm');

    openAddBtn.addEventListener('click', () => openModal(addModal, addContainer));
    closeAddBtn.addEventListener('click', () => closeModal(addModal, addContainer));
    cancelAddBtn.addEventListener('click', () => closeModal(addModal, addContainer));

    addForm.addEventListener('submit', (e) => {
      e.preventDefault();
      closeModal(addModal, addContainer);
      showToast('تمت إضافة الدواء بنجاح والمزامنة مع قاعدة هيئة الدواء المصرية');
      addForm.reset();
    });

    // Import Modal Handling
    const importModal = document.getElementById('importModal');
    const importContainer = document.getElementById('importContainer');
    const openImportBtn = document.getElementById('openImportModal');
    const closeImportBtn = document.getElementById('closeImportModal');
    const cancelImportBtn = document.getElementById('cancelImport');
    const confirmImport = document.getElementById('confirmImport');

    openImportBtn.addEventListener('click', () => openModal(importModal, importContainer));
    closeImportBtn.addEventListener('click', () => closeModal(importModal, importContainer));
    cancelImportBtn.addEventListener('click', () => closeModal(importModal, importContainer));
    confirmImport.addEventListener('click', () => {
      closeModal(importModal, importContainer);
      showToast('جاري قراءة الملف وتحديث مستودع الصيدلية...');
    });
  })();
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-1px_12px_rgba(23,23,23,0.03)] py-space-lg"><div class="w-full px-gutter flex flex-col md:flex-row items-center justify-between gap-space-md text-center md:text-right"><div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm"><span class="material-symbols-outlined text-primary-container text-[20px]">verified_user</span><span>منصة دوائي - بوابة الصيدليات المعتمدة © جميع الحقوق محفوظة</span></div><div class="flex items-center gap-space-md font-label-sm text-label-sm text-on-surface-variant"><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">الامتثال لمعايير هيئة الدواء المصرية هيئة الدواء المصرية</span><span class="px-space-sm py-space-xs bg-surface-container rounded-lg">معايير الربط الأمني HL7</span></div></div></footer>
@endsection
