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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">{{ auth()->user()->notifications()->whereNull('read_at')->count() }}</span></a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()?->name ?: 'المريض' }}</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
@php($profile = $profile ?? $user->patientProfile)
@if(session('status'))
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin pt-space-md"><div class="p-space-md rounded-xl bg-emerald-50 text-emerald-800 font-label-lg text-label-lg font-bold">{{ session('status') }}</div></div>
@endif
@if($errors->any())
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin pt-space-md"><div class="p-space-md rounded-xl bg-error-container text-on-error-container font-body-sm text-body-sm"><ul class="list-disc pr-4">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
@endif
<!-- Dynamic Patient Profile Workspace -->
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-lg">
<!-- Top Identity Card (Patient Overview & Vitals Summary) -->
<div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
<div class="absolute -top-16 -left-16 w-56 h-56 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-md lg:gap-space-lg z-10 w-full lg:w-auto">
<div class="relative">
<div class="w-24 h-24 lg:w-28 lg:h-28 rounded-full overflow-hidden shadow-md bg-surface-container-high flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="A dignified portrait of a middle-aged Egyptian male with a gentle warm smile, neat traditional beard, wearing crisp modern casual clothing, natural studio lighting with soft ambient tones in a calm clinical pharmacy setting" src="{{ asset('assets/photo-placeholder.svg') }}"/>
</div>
<button class="absolute bottom-0 left-0 bg-primary text-on-primary w-8 h-8 rounded-full flex items-center justify-center shadow-md hover:bg-secondary transition-all" title="تحديث الصورة الشخصية" type="button">
<span class="material-symbols-outlined text-[18px]">photo_camera</span>
</button>
</div>
<div class="flex flex-col gap-space-xs">
<div class="flex flex-wrap items-center gap-space-sm">
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">{{ auth()->user()->name }}</h1>
<span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary-fixed/60 text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;">verified</span>
              عضوية دوائي معتمدة
            </span>
</div>
<div class="flex flex-wrap items-center gap-space-md text-on-surface-variant font-body-md text-body-md">
<span class="flex items-center gap-1.5" dir="ltr">
<span class="material-symbols-outlined text-[18px] text-tertiary">phone</span>
<span>{{ $user->phone }}</span>
</span>
<span class="w-1.5 h-1.5 rounded-full bg-surface-container-highest"></span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-tertiary">badge</span>
<span>رقم الملف الطبي: <strong class="text-on-surface font-semibold" dir="ltr">#MED-{{ str_pad((string) $user->id, 5, '0', STR_PAD_LEFT) }}</strong></span>
</span>
</div>
<div class="flex items-center gap-2 mt-1">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-surface-container text-tertiary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">local_hospital</span>
              مريض مسجل منذ: {{ dw_date($user->created_at, 'Y-m') }}
            </span>
</div>
</div>
</div>
<!-- Quick Medical Indicators Mini-Bento -->
<div class="w-full lg:w-auto flex flex-wrap sm:flex-nowrap items-center gap-space-sm z-10">
<div class="flex-1 sm:flex-none flex items-center gap-space-sm p-3.5 px-5 rounded-xl bg-surface-container-low min-w-[140px]">
<div class="w-10 h-10 rounded-lg bg-error-container text-error flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">bloodtype</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">فصيلة الدم</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $profile?->blood_type ?: 'غير محدد' }}</span>
</div>
</div>
<div class="flex-1 sm:flex-none flex items-center gap-space-sm p-3.5 px-5 rounded-xl bg-surface-container-low min-w-[140px]">
<div class="w-10 h-10 rounded-lg bg-primary-fixed text-primary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">prescriptions</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الوصفات النشطة</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ number_format($prescriptionsCount) }} وصفة</span>
</div>
</div>
</div>
</div>
<!-- Navigation Tabs -->
<div class="w-full overflow-x-auto no-scrollbar">
<nav class="flex items-center gap-space-xs p-1.5 bg-surface-container-low rounded-xl w-max sm:w-full min-w-[620px]" id="profile-tabs">
<button class="tab-button flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-lg font-label-lg text-label-lg transition-all duration-200 bg-surface-container-lowest text-primary shadow-sm font-bold" data-tab-target="personal" type="button">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">person</span>
          البيانات الشخصية
        </button>
<button class="tab-button flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-lg font-label-lg text-label-lg transition-all duration-200 text-on-surface-variant hover:text-on-surface font-medium" data-tab-target="addresses" type="button">
<span class="material-symbols-outlined text-[20px]">home_pin</span>
          عناوين التوصيل
        </button>
<button class="tab-button flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-lg font-label-lg text-label-lg transition-all duration-200 text-on-surface-variant hover:text-on-surface font-medium" data-tab-target="security" type="button">
<span class="material-symbols-outlined text-[20px]">lock_reset</span>
          الأمان وكلمة المرور
        </button>
<button class="tab-button flex-1 flex items-center justify-center gap-2 py-3 px-4 rounded-lg font-label-lg text-label-lg transition-all duration-200 text-on-surface-variant hover:text-on-surface font-medium" data-tab-target="notifications" type="button">
<span class="material-symbols-outlined text-[20px]">notifications_active</span>
          تفضيلات الإشعارات
        </button>
</nav>
</div>
<!-- TAB 1: Personal Data Content -->
<section class="tab-pane flex flex-col gap-space-lg" id="tab-personal">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">المعلومات الشخصية والطبية الأساسية</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">تساعد هذه البيانات صيادلة منصة دوائي في تدقيق الجرعات ومطابقة موانع الاستعمال بدقة كاملة.</p>
</div>
<!-- Allergy Alert Banner -->
@if($profile?->allergies && ! str_contains(mb_strtolower($profile->allergies), 'لا يوجد'))
<div class="flex items-start gap-space-md p-space-md rounded-xl bg-error-container text-on-error-container">
<span class="material-symbols-outlined text-[26px] text-error flex-shrink-0 mt-0.5">warning</span>
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg font-bold">تنبيه الحساسية الدوائية المسجلة</span>
<p class="font-body-sm text-body-sm text-error">{{ $profile->allergies }} — يتم تنبيه الصيدلي تلقائياً عند فحص وصفاتك لمنع أي تداخل دوائي.</p>
</div>
</div>
@endif
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-lg" id="profile-form" method="POST" action="{{ route('patient.profile.update') }}">
@csrf
@method('PUT')
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="full-name">الاسم بالكامل (ثلاثي أو رباعي)</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="full-name" name="name" required type="text" value="{{ old('name', $user->name) }}"/>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px]">badge</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="phone-number">رقم الهاتف المحمول</label>
<div class="relative flex items-center" dir="ltr">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all text-left" id="phone-number" name="phone" required type="tel" value="{{ old('phone', $user->phone) }}"/>
<span class="material-symbols-outlined absolute right-3 text-tertiary text-[20px]">phone</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="email">البريد الإلكتروني (لتسجيل الدخول)</label>
<div class="relative flex items-center" dir="ltr">
<input class="w-full h-12 px-4 bg-surface-container rounded-xl text-on-surface-variant font-body-md text-body-md text-left" disabled id="email" type="email" value="{{ $user->email ?? '—' }}"/>
<span class="material-symbols-outlined absolute right-3 text-tertiary text-[20px]">mail</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="birthdate">تاريخ الميلاد</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="birthdate" name="birth_date" type="date" value="{{ old('birth_date', $profile?->birth_date ? \Illuminate\Support\Carbon::parse($profile->birth_date)->format('Y-m-d') : '') }}"/>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px]">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="blood-type">فصيلة الدم</label>
<div class="relative flex items-center">
<select class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all appearance-none cursor-pointer" id="blood-type" name="blood_type">
<option value="">غير محدد</option>
@foreach(['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $bloodType)
<option value="{{ $bloodType }}" @selected(old('blood_type', $profile?->blood_type) === $bloodType)>{{ $bloodType }}</option>
@endforeach
</select>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px] pointer-events-none">expand_more</span>
</div>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="allergy-notes">ملاحظات الحساسية الدوائية</label>
<textarea class="w-full p-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="allergy-notes" name="allergies" rows="2">{{ old('allergies', $profile?->allergies) }}</textarea>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="chronic-notes">الأمراض المزمنة</label>
<textarea class="w-full p-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="chronic-notes" name="chronic_conditions" rows="2">{{ old('chronic_conditions', $profile?->chronic_conditions) }}</textarea>
<span class="font-body-sm text-body-sm text-on-surface-variant">تتم مراجعة أي تعديلات على الحساسية الدوائية من قِبل الفريق الصيدلي المختص قبل تطبيقها.</span>
</div>
</form>
</div>
</section>
<!-- TAB 2: Delivery Addresses Content -->
<section class="tab-pane hidden flex flex-col gap-space-lg" id="tab-addresses">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-space-md">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">عناوين استلام الأدوية</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">حدد العناوين المعتمدة لتوصيل الأدوية المبردة والوصفات الشهرية بأمان وسرعة.</p>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container px-3 py-1.5 rounded-xl">العناوين تُدار من صفحة إتمام الطلب</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
@forelse($user->addresses as $address)
<div class="relative bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex items-start justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl {{ $address->is_default ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface' }} flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">home</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ $address->label }}</span>
@if($address->is_default)
<span class="px-2 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm">العنوان الرئيسي</span>
@endif
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">{{ trim(($profile?->area ?? '') . '، ' . ($profile?->city ?? ''), '، ') }}</span>
</div>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface">{{ $address->address }}</p>
<div class="flex items-center justify-between pt-2">
<span class="flex items-center gap-1.5 font-label-md text-label-md text-primary font-semibold" dir="ltr">{{ $address->phone ?: $user->phone }}</span>
<span class="font-label-sm text-label-sm text-tertiary">{{ dw_date($address->updated_at, 'Y-m-d') }}</span>
</div>
</div>
@empty
<div class="md:col-span-2 p-space-lg rounded-xl bg-surface-container-low text-on-surface-variant font-body-sm text-body-sm">لا توجد عناوين مسجلة بعد. يُضاف العنوان تلقائياً عند إتمام أول طلب توصيل.</div>
@endforelse
</div>
</section>
<!-- TAB 3: Security & Password Content -->
<section class="tab-pane hidden flex flex-col gap-space-lg" id="tab-security">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">إدارة كلمة المرور وحماية الحساب</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">تأكد من اختيار كلمة مرور معقدة لحماية سجلاتك الطبية ووصفاتك الصيدلانية المحفوظة.</p>
</div>
<form class="max-w-2xl flex flex-col gap-space-md" method="POST" action="{{ route('patient.profile.password') }}">
@csrf
@method('PUT')
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="current-pwd">كلمة المرور الحالية</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="current-pwd" name="current_password" placeholder="••••••••••••" required type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('current-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
@error('current_password')<span class="font-body-sm text-body-sm text-error">{{ $message }}</span>@enderror
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="new-pwd">كلمة المرور الجديدة</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="new-pwd" name="password" placeholder="8 أحرف كحد أدنى" required type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('new-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
@error('password')<span class="font-body-sm text-body-sm text-error">{{ $message }}</span>@enderror
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="confirm-pwd">تأكيد كلمة المرور الجديدة</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="confirm-pwd" name="password_confirmation" placeholder="أعد كتابة كلمة المرور الجديدة" required type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('confirm-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<button class="self-start px-6 py-3 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-bold hover:bg-secondary transition-all" type="submit">تحديث كلمة المرور</button>
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">إرشادات الأمان الطبي لمنصة دوائي:</span>
<ul class="flex flex-col gap-1 text-on-surface-variant font-body-sm text-body-sm pr-4 list-disc">
<li>استخدم مزيجاً من الحروف الكبيرة والصغيرة والأرقام والرموز الخاصة.</li>
<li>لا تشارك كلمة المرور مع أي شخص بما في ذلك موظفي الدعم أو التوصيل.</li>
<li>تسجيل الخروج متاح من زر الخروج في أعلى الصفحة في أي وقت.</li>
</ul>
</div>
</form>
</div>
</section>
<!-- TAB 4: Notification Preferences Content -->
<section class="tab-pane hidden flex flex-col gap-space-lg" id="tab-notifications">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">تفضيلات التنبيهات والإشعارات</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">هذه التفضيلات قيد التفعيل: إشعارات الطلبات والوصفات تصل حالياً داخل التطبيق فقط.</p>
</div>
<div class="flex flex-col gap-space-md">
<!-- Notification Option 1 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">sms</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">إشعارات الرسائل النصية القصيرة (SMS)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">استلام كود استلام الدواء وتحديثات الشحن المباشرة على هاتفك المسجل ({{ $user->phone }}).</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
<input checked="" class="sr-only peer" type="checkbox" disabled/>
<div class="w-12 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<!-- Notification Option 2 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">notifications</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">إشعارات التطبيق اللحظية (Push Notifications)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تنبيهات فورية عند اعتماد الوصفة من الصيدلي، وتتبع خط سير المندوب على الخريطة.</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
<input checked="" class="sr-only peer" type="checkbox" disabled/>
<div class="w-12 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<!-- Notification Option 3 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">alarm_on</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">تذكيرات مواعيد الجرعات وتجديد الوصفة</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تنبيه ذكي قبل نفاد عبوات الأدوية المزمنة بخمسة أيام لتسهيل إعادة الطلب بضغطة واحدة.</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
<input checked="" class="sr-only peer" type="checkbox" disabled/>
<div class="w-12 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
<!-- Notification Option 4 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">mail</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">الفواتير الإلكترونية والتقارير الطبية عبر البريد</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">إرسال الفاتورة الضريبية وتقارير التغطية التأمينية لكل طلب منجز إلى بريدك الإلكتروني.</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
<input class="sr-only peer" type="checkbox" disabled/>
<div class="w-12 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
</div>
</div>
</section>
<div class="sticky bottom-4 z-40 bg-surface-container-lowest/95 backdrop-blur-md rounded-xl p-space-md shadow-xl flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md w-full sm:w-auto">
<span class="material-symbols-outlined text-[18px] text-tertiary">lock</span>
<span>تعديلاتك تُحفظ في قاعدة بيانات دوائي مباشرة بعد الضغط على حفظ.</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<a class="w-full sm:w-auto px-6 py-3 rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold hover:bg-surface-container-high transition-all text-center" href="{{ route('patient.profile') }}">
          إلغاء التغييرات
        </a>
<button class="w-full sm:w-auto px-8 py-3 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-bold hover:bg-secondary transition-all shadow-md flex items-center justify-center gap-2" form="profile-form" id="save-button" type="submit">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
          حفظ التعديلات
        </button>
</div>
</div>
</div>
<script>
    // Pure Vanilla Interactive Tabs
    const tabButtons = document.querySelectorAll('#profile-tabs .tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(button => {
      button.addEventListener('click', () => {
        const targetId = button.getAttribute('data-tab-target');

        tabButtons.forEach(btn => {
          btn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm', 'font-bold');
          btn.classList.add('text-on-surface-variant', 'font-medium');
        });

        button.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm', 'font-bold');
        button.classList.remove('text-on-surface-variant', 'font-medium');

        tabPanes.forEach(pane => {
          pane.classList.add('hidden');
        });

        const activePane = document.getElementById('tab-' + targetId);
        if (activePane) {
          activePane.classList.remove('hidden');
        }
      });
    });

    // Password Toggle Helper
    function togglePasswordVisibility(id) {
      const input = document.getElementById(id);
      if (!input) return;
      if (input.type === 'password') {
        input.type = 'text';
      } else {
        input.type = 'password';
      }
    }

    // Feedback Notification on Save
  </script>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
