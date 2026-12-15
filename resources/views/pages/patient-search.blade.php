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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()?->name ?: 'المريض' }}</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<!-- Dynamic Clinical Aura Glow Background -->
<div class="relative w-full max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin pb-space-xl">
<!-- Top Filter & Search Hub -->
<section class="relative pt-space-lg pb-space-md">
<!-- Ambient Glow Decorator -->
<div class="absolute -top-10 right-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="absolute top-1/2 left-10 w-72 h-72 bg-secondary-container/5 rounded-full blur-2xl pointer-events-none -z-10"></div>
<!-- Header Content Block -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div>
<div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-primary-fixed/60 text-on-primary-fixed mb-space-sm">
<span class="material-symbols-outlined text-[18px]">verified</span>
<span class="font-label-md text-label-md font-bold">شبكة صيدليات معتمدة وموثوقة</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">البحث المباشر عن الأدوية</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl">ابحث عن الدواء وتعرّف على الصيدليات المتاح لديها.</p>
</div>
<!-- Quick Live Telemetry Indicator -->
<div class="flex items-center gap-space-md self-start md:self-auto bg-surface-container-lowest p-space-sm rounded-xl shadow-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined">inventory_2</span>
</div>
<div class="flex flex-col pr-space-xs">
<span class="font-label-sm text-label-sm text-on-surface-variant">الأدوية المتاحة الآن</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">14,820 <span class="font-label-md text-label-md text-on-surface-variant font-normal">صنف</span></span>
</div>
</div>
</div>
<!-- Main Search Input Bar -->
<div class="relative bg-surface-container-lowest rounded-2xl shadow-md p-space-sm md:p-space-md transition-all duration-300 focus-within:shadow-xl focus-within:ring-2 focus-within:ring-primary-container/20">
<div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-space-sm">
<!-- Text Input Field -->
<div class="relative flex-1 flex items-center">
<span class="material-symbols-outlined absolute right-space-md text-primary text-[28px]">search</span>
<input class="w-full bg-surface-container-low/60 rounded-xl pr-14 pl-10 py-3.5 text-on-surface font-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest transition-colors" id="medication-search" placeholder="ابحث بالاسم التجاري أو العلمي، مثلاً: أوجمنتين، باراسيتامول، Omeprazole..." type="text" value="أوجمنتين"/>
<button class="absolute left-space-sm p-1 rounded-lg text-outline hover:text-on-surface hover:bg-surface-container-high transition-colors" title="مسح">
<span class="material-symbols-outlined text-[20px]">close</span>
</button>
</div>
<!-- Quick Dropdown / Scope Selector -->
<div class="flex items-center gap-space-sm">
<div class="relative flex-1 lg:w-48">
<select class="w-full appearance-none bg-surface-container-low/60 rounded-xl px-space-md py-3.5 font-label-lg text-label-lg text-on-surface focus:outline-none cursor-pointer">
<option>كل المدن (المنصورة)</option>
<option>القاهرة</option>
<option>الإسكندرية</option>
<option>الجيزة</option>
</select>
<span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[20px]">expand_more</span>
</div>
<!-- Main CTA Search Button -->
<button class="px-space-xl py-3.5 bg-primary-container text-on-primary rounded-xl font-label-lg text-label-lg font-bold flex items-center justify-center gap-space-sm hover:bg-secondary-container transition-all shadow-sm">
<span>تحديث البحث</span>
<span class="material-symbols-outlined text-[20px]">tune</span>
</button>
</div>
</div>
<!-- Fast Pharmacy Category Chips -->
<div class="mt-space-md pt-space-sm flex items-center gap-space-sm overflow-x-auto pb-1 scrollbar-none">
<span class="font-label-sm text-label-sm text-on-surface-variant shrink-0 font-bold ml-space-xs">التصنيفات الشائعة:</span>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-primary-container text-on-primary font-label-md text-label-md font-bold flex items-center gap-1 shadow-sm transition-transform active:scale-95">
<span class="material-symbols-outlined text-[16px]">category</span>
<span>الكل (6)</span>
</button>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md font-medium flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">healing</span>
<span>المسكنات وخافضات الحرارة</span>
</button>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md font-medium flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">biotech</span>
<span>المضادات الحيوية</span>
</button>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md font-medium flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">spa</span>
<span>أدوية الحساسية والجيوب</span>
</button>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md font-medium flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">cardiology</span>
<span>الأمراض المزمنة</span>
</button>
<button class="shrink-0 px-space-md py-1.5 rounded-full bg-surface-container-low text-on-surface hover:bg-surface-container-high font-label-md text-label-md font-medium flex items-center gap-1 transition-colors">
<span class="material-symbols-outlined text-[16px] text-primary">vital_signs</span>
<span>الفيتامينات والمكملات</span>
</button>
</div>
</div>
</section>
<!-- Interactive Filtering Toggles & Context Sub-bar -->
<div class="mt-space-md mb-space-lg flex flex-wrap items-center justify-between gap-space-md bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
<!-- Filter Segment Pills -->
<div class="flex flex-wrap items-center gap-space-sm">
<span class="font-label-md text-label-md text-on-surface-variant font-semibold">تصفية حسب:</span>
<!-- Toggle: In Stock Only -->
<label class="inline-flex items-center gap-2 px-space-md py-1.5 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors select-none">
<input checked="" class="w-4 h-4 accent-primary rounded cursor-pointer" type="checkbox"/>
<span class="font-label-md text-label-md font-semibold text-on-surface">متوفر فورياً فقط</span>
</label>
<!-- Toggle: Over-The-Counter (No Rx) -->
<label class="inline-flex items-center gap-2 px-space-md py-1.5 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors select-none">
<input class="w-4 h-4 accent-primary rounded cursor-pointer" type="checkbox"/>
<span class="font-label-md text-label-md font-semibold text-on-surface">بدون وصفة طبية (OTC)</span>
</label>
<!-- Toggle: Nearest Pharmacy -->
<label class="inline-flex items-center gap-2 px-space-md py-1.5 rounded-xl bg-surface-container-low cursor-pointer hover:bg-surface-container-high transition-colors select-none">
<input checked="" class="w-4 h-4 accent-primary rounded cursor-pointer" type="checkbox"/>
<span class="font-label-md text-label-md font-semibold text-on-surface">الأقرب لموقعي الحـالي</span>
</label>
<!-- Price Range Pill -->
<div class="flex items-center gap-1.5 px-space-md py-1.5 rounded-xl bg-surface-container-low text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">sell</span>
<span class="font-label-md text-label-md font-semibold">السعر: أقل من 150 ج.م</span>
</div>
</div>
<!-- Results Count & Sorting Selector -->
<div class="flex items-center gap-space-md mr-auto">
<span class="font-label-sm text-label-sm text-on-surface-variant">تم العثور على <strong class="text-on-surface font-bold">8 نتائج متوافقة</strong></span>
<div class="relative">
<select class="bg-surface-container-low font-label-md text-label-md text-on-surface font-bold py-1.5 pr-3 pl-8 rounded-xl appearance-none cursor-pointer focus:outline-none">
<option>ترتيب: الأكثر تطابقاً</option>
<option>الأقل سعراً أولاً</option>
<option>الأقرب للصيدلية</option>
<option>الأعلى تقييماً</option>
</select>
<span class="material-symbols-outlined absolute left-2 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[16px]">sort</span>
</div>
</div>
</div>
<!-- Medication Results Bento / Asymmetric Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
<!-- Medicine Card 1: Augmentin 1g (Prescription required) -->
@forelse($medicines as $medicine)
<article class="bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all p-space-md flex flex-col gap-space-sm">
<div class="flex items-start justify-between gap-space-sm">
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface m-0">{{ $medicine->name_ar }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0" dir="ltr">{{ $medicine->name_en }}</p>
</div>
@if($medicine->requires_prescription)
<span class="px-2 py-1 rounded-full bg-rose-50 text-rose-700 font-label-sm text-label-sm whitespace-nowrap">بوصفة طبية</span>
@else
<span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-700 font-label-sm text-label-sm whitespace-nowrap">بدون وصفة</span>
@endif
</div>
<div class="flex flex-wrap items-center gap-space-sm font-label-md text-label-md text-on-surface-variant">
<span>{{ $medicine->category }}</span>
<span>•</span>
<span>{{ $medicine->form }} {{ $medicine->strength }}</span>
</div>
<div class="flex items-center justify-between border-t border-outline-variant/40 pt-space-sm">
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ dw_money($medicine->price) }}</span>
<div class="flex items-center gap-2">
<a class="px-space-md py-space-xs rounded-lg bg-surface-container-low font-label-lg text-label-lg" href="{{ route('patient.medicine', $medicine) }}">التفاصيل</a>
<a class="px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg" href="{{ route('patient.orders.create', ['medicine' => $medicine->id]) }}">اطلب</a>
</div>
</div>
</article>
@empty
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg text-center font-body-md text-body-md text-on-surface-variant">لا يوجد دواء مطابق لبحثك.</div>
@endforelse
<div class="mt-space-md">{{ $medicines->links() }}</div>
>
</div>
<!-- Bottom Service Callout: Upload Prescription Directly -->
<div class="mt-space-xl bg-gradient-to-l from-primary/10 via-surface-container-lowest to-surface-container-lowest rounded-2xl p-space-lg md:p-space-xl shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-16 h-16 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-md">
<span class="material-symbols-outlined text-[36px]">document_scanner</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-on-surface font-bold">لم تجد الدواء أو تملك وصفة طبية مصورة؟</h3>
<p class="font-body-md text-body-md text-on-surface-variant">ارفع صورة الروشتة الآن وسيقوم الصيدلي الأقرب إليك بمطابقة الأصناف وتجهيزها فوراً.</p>
</div>
</div>
<button class="shrink-0 px-space-xl py-3.5 bg-primary text-on-primary rounded-xl font-label-lg text-label-lg font-bold hover:bg-secondary transition-all shadow-md flex items-center gap-2">
<span class="material-symbols-outlined text-[20px]">cloud_upload</span>
<span>رفع وصفة طبية جديدة</span>
</button>
</div>
</div>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
