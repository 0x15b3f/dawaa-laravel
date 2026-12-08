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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-on-primary shadow-sm"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary font-bold leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">المريض</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<!-- Dynamic Patient Profile Workspace -->
<div class="max-w-[1280px] w-full mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col gap-space-lg">
<!-- Top Identity Card (Patient Overview & Vitals Summary) -->
<div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
<div class="absolute -top-16 -left-16 w-56 h-56 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none"></div>
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-md lg:gap-space-lg z-10 w-full lg:w-auto">
<div class="relative">
<div class="w-24 h-24 lg:w-28 lg:h-28 rounded-full overflow-hidden shadow-md bg-surface-container-high flex items-center justify-center">
<img class="w-full h-full object-cover" data-alt="A dignified portrait of a middle-aged Egyptian male with a gentle warm smile, neat traditional beard, wearing crisp modern casual clothing, natural studio lighting with soft ambient tones in a calm clinical pharmacy setting" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD4At1ny4VC_td-dxxDrShQkSW-sWLGkfbijPo34Tb09XrF5oEAg7qWKmMt80FEXI1o3pn3m-S1U6_2RJnKgtO7reIe0UlO9i8boiDAngACz0E5nfUHWvg0ZAZIJ7H3G-42wEO7aRb8JyY0He78suE-E0IOfDI-Bp2Fy2SUmvtscioxgw29e4z6uOLsSwzlmNu9RKVmEZgLXmepz-LHiq2mvS3bjktCGSZXkTPO7SJ4"/>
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
<span>01012345678</span>
</span>
<span class="w-1.5 h-1.5 rounded-full bg-surface-container-highest"></span>
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[18px] text-tertiary">badge</span>
<span>رقم الملف الطبي: <strong class="text-on-surface font-semibold">#MED-88402</strong></span>
</span>
</div>
<div class="flex items-center gap-2 mt-1">
<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-surface-container text-tertiary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]">local_hospital</span>
              مريض مسجل منذ: نوفمبر 2022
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
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">O+ (موجب)</span>
</div>
</div>
<div class="flex-1 sm:flex-none flex items-center gap-space-sm p-3.5 px-5 rounded-xl bg-surface-container-low min-w-[140px]">
<div class="w-10 h-10 rounded-lg bg-primary-fixed text-primary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">prescriptions</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الوصفات النشطة</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">3 وصفات</span>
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
<div class="flex items-start gap-space-md p-space-md rounded-xl bg-error-container text-on-error-container">
<span class="material-symbols-outlined text-[26px] text-error flex-shrink-0 mt-0.5">warning</span>
<div class="flex flex-col gap-0.5">
<span class="font-label-lg text-label-lg font-bold">تنبيه الحساسية الدوائية المسجلة</span>
<p class="font-body-sm text-body-sm text-error">لديك حساسية مسجلة تجاه مركبات <span class="font-bold underline">البنسلين ومشتقاته (Penicillin)</span>. يتم تنبيه أي صيدلي تلقائياً عند فحص وصفاتك الطبية لمنع حدوث أي تداخلات أو حساسية مفرطة.</p>
</div>
</div>
<form class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="full-name">الاسم بالكامل (ثلاثي أو رباعي)</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="full-name" type="text" value="{{ auth()->user()->name }}"/>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px]">badge</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="phone-number">رقم الهاتف المحمول</label>
<div class="relative flex items-center" dir="ltr">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all text-left" id="phone-number" type="tel" value="01012345678"/>
<span class="material-symbols-outlined absolute right-3 text-tertiary text-[20px]">phone</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="birthdate">تاريخ الميلاد</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="birthdate" type="date" value="1988-06-14"/>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px]">calendar_today</span>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="blood-type">فصيلة الدم</label>
<div class="relative flex items-center">
<select class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all appearance-none cursor-pointer" id="blood-type">
<option value="O+">O+ (موجب)</option>
<option value="O-">O- (سالب)</option>
<option value="A+">A+ (موجب)</option>
<option value="A-">A- (سالب)</option>
<option value="B+">B+ (موجب)</option>
<option value="B-">B- (سالب)</option>
<option value="AB+">AB+ (موجب)</option>
<option value="AB-">AB- (سالب)</option>
</select>
<span class="material-symbols-outlined absolute left-3 text-tertiary text-[20px] pointer-events-none">expand_more</span>
</div>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="allergy-notes">ملاحظات الحساسية والأمراض المزمنة</label>
<textarea class="w-full p-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="allergy-notes" rows="3">حساسية شديدة مؤكدة من البنسلين ومضادات البيتا لاكتام، مع وجود ربو تحسسي خفيف موسمي.</textarea>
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
<button class="inline-flex items-center gap-2 px-space-md py-2.5 rounded-xl bg-primary-fixed text-primary font-label-lg text-label-lg font-bold hover:bg-secondary-fixed transition-all" type="button">
<span class="material-symbols-outlined text-[20px]">add_location_alt</span>
            + إضافة عنوان توصيل جديد
          </button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<!-- Primary Home Card -->
<div class="relative bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex items-start justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">home</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">المنزل</span>
<span class="px-2 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm">العنوان الرئيسي</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">المنصورة، حي الزهور</span>
</div>
</div>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container transition-all flex items-center justify-center" title="تعديل" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface">شارع سعد زغلول، فيلا 42، بالقرب من مسجد الزهور الكبير. الرمز البريدي: 35511.</p>
<div class="flex items-center justify-between pt-2">
<span class="flex items-center gap-1.5 font-label-md text-label-md text-primary font-semibold">
<span class="material-symbols-outlined text-[18px]">verified</span>
                معتمد للتوصيل المبرد
              </span>
<span class="font-label-sm text-label-sm text-tertiary">آخر طلب: منذ 4 أيام</span>
</div>
</div>
<!-- Secondary Work Card -->
<div class="relative bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between gap-space-md shadow-sm">
<div class="flex items-start justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-xl bg-surface-container-high text-on-surface flex items-center justify-center">
<span class="material-symbols-outlined text-[22px]">apartment</span>
</div>
<div>
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">مقر العمل</span>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant">المنصورة، شارع قناة السويس</span>
</div>
</div>
<div class="flex items-center gap-1">
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container transition-all flex items-center justify-center" title="تعديل" type="button">
<span class="material-symbols-outlined text-[18px]">edit</span>
</button>
<button class="w-8 h-8 rounded-lg text-on-surface-variant hover:text-error hover:bg-surface-container transition-all flex items-center justify-center" title="حذف" type="button">
<span class="material-symbols-outlined text-[18px]">delete</span>
</button>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface">برج النيل، الطابق 18، شركة الحلول الرقمية، استلام من الاستقبال الرئيسي.</p>
<div class="flex items-center justify-between pt-2">
<button class="font-label-md text-label-md text-primary font-bold hover:underline" type="button">
                تعيين كعنوان رئيسي
              </button>
<span class="font-label-sm text-label-sm text-tertiary">التسليم 9 ص - 5 م</span>
</div>
</div>
</div>
<!-- Static Delivery Location Preview -->
<div class="w-full flex flex-col gap-2">
<span class="font-label-lg text-label-lg font-bold text-on-surface">نطاق التغطية الصيدلانية السريعة لعنوانك الرئيسي</span>
<div class="w-full h-44 rounded-xl bg-cover bg-center overflow-hidden relative shadow-inner" data-location="Al Malqa, Mansoura, Egypt" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC5M35BR1EGSv-Z-QQsfZMbETq4JEUBTegG1heb_nCN7B3hy4vu24hbknZcuejS1nn3VxXVVGRii5GF9RzHCGzOAloKxDkD3ZdncuciXN4UFrkeNOfclyjtLM3GS7fOjHG6JI6oQIDw1kY3aXBRFQ0duzweCs2gewOXQ3dqObjEiVEd_Tq14V90n76Ko1RSokRo9CTPFr9QX8PQazNx0aabWyaW8bRjkrwARxNEBFSS')">
<div class="absolute inset-0 bg-inverse-surface/10 flex items-center justify-center">
<span class="px-4 py-2 rounded-xl bg-surface-container-lowest/90 backdrop-blur-md text-on-surface font-label-md text-label-md shadow-md flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[20px]">local_shipping</span>
                توصيل خلال أقل من 45 دقيقة من أقرب صيدلية مناوبة بالزهور
              </span>
</div>
</div>
</div>
</div>
</section>
<!-- TAB 3: Security & Password Content -->
<section class="tab-pane hidden flex flex-col gap-space-lg" id="tab-security">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">إدارة كلمة المرور وحماية الحساب</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">تأكد من اختيار كلمة مرور معقدة لحماية سجلاتك الطبية ووصفاتك الصيدلانية المحفوظة.</p>
</div>
<div class="max-w-2xl flex flex-col gap-space-md">
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="current-pwd">كلمة المرور الحالية</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="current-pwd" placeholder="••••••••••••" type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('current-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="new-pwd">كلمة المرور الجديدة</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="new-pwd" placeholder="8 أحرف كحد أدنى تشمل أرقاماً ورموزاً" type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('new-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<div class="flex flex-col gap-2">
<label class="font-label-lg text-label-lg text-on-surface font-semibold" for="confirm-pwd">تأكيد كلمة المرور الجديدة</label>
<div class="relative flex items-center">
<input class="w-full h-12 px-4 bg-surface-container-low rounded-xl text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all" id="confirm-pwd" placeholder="أعد كتابة كلمة المرور الجديدة" type="password"/>
<button class="absolute left-3 text-tertiary hover:text-on-surface flex items-center" onclick="togglePasswordVisibility('confirm-pwd')" type="button">
<span class="material-symbols-outlined text-[20px]">visibility</span>
</button>
</div>
</div>
<!-- Password Guidelines List -->
<div class="p-space-md rounded-xl bg-surface-container-low flex flex-col gap-2">
<span class="font-label-md text-label-md font-bold text-on-surface">إرشادات الأمان الطبي لمنصة دوائي:</span>
<ul class="flex flex-col gap-1 text-on-surface-variant font-body-sm text-body-sm pr-4 list-disc">
<li>استخدم مزيجاً من الحروف الكبيرة والصغيرة والأرقام والرموز الخاصة.</li>
<li>لا تشارك كلمة المرور مع أي شخص بما في ذلك موظفي الدعم أو التوصيل.</li>
<li>يتم تسجيل الخروج التلقائي عند انعدام النشاط لمدة 30 يوماً حفاظاً على خصوصية ملفك.</li>
</ul>
</div>
</div>
</div>
</section>
<!-- TAB 4: Notification Preferences Content -->
<section class="tab-pane hidden flex flex-col gap-space-lg" id="tab-notifications">
<div class="bg-surface-container-lowest rounded-xl p-space-lg lg:p-space-xl shadow-sm flex flex-col gap-space-lg">
<div>
<h2 class="font-headline-sm text-headline-sm text-on-surface font-bold">تفضيلات التنبيهات والإشعارات</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">تحكم في كيفية استلام تنبيهات تحضير الوصفات، حركة مندوب التوصيل، والتذكير بمواعيد تجديد الأدوية الدورية.</p>
</div>
<div class="flex flex-col gap-space-md">
<!-- Notification Option 1 -->
<div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between gap-space-md">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[24px] mt-0.5">sms</span>
<div class="flex flex-col">
<span class="font-label-lg text-label-lg font-bold text-on-surface">إشعارات الرسائل النصية القصيرة (SMS)</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">استلام كود استلام الدواء وتحديثات الشحن المباشرة على هاتفك المسجل (01012345678).</span>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer flex-shrink-0">
<input checked="" class="sr-only peer" type="checkbox"/>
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
<input checked="" class="sr-only peer" type="checkbox"/>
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
<input checked="" class="sr-only peer" type="checkbox"/>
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
<input class="sr-only peer" type="checkbox"/>
<div class="w-12 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-container"></div>
</label>
</div>
</div>
</div>
</section>
<!-- Global Form Action Bar -->
<div class="sticky bottom-4 z-40 bg-surface-container-lowest/95 backdrop-blur-md rounded-xl p-space-md shadow-xl flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md w-full sm:w-auto">
<span class="material-symbols-outlined text-[18px] text-tertiary">lock</span>
<span>بياناتك الصحية مشفرة بالكامل طبقاً لمعايير الهيئة العامة للغذاء والدواء.</span>
</div>
<div class="flex items-center gap-space-sm w-full sm:w-auto justify-end">
<button class="w-full sm:w-auto px-6 py-3 rounded-xl bg-surface-container text-on-surface font-label-lg text-label-lg font-semibold hover:bg-surface-container-high transition-all" type="button">
          إلغاء التغييرات
        </button>
<button class="w-full sm:w-auto px-8 py-3 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-bold hover:bg-secondary transition-all shadow-md flex items-center justify-center gap-2" id="save-button" type="button">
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
    const saveButton = document.getElementById('save-button');
    if (saveButton) {
      saveButton.addEventListener('click', () => {
        const originalContent = saveButton.innerHTML;
        saveButton.innerHTML = `<span class="material-symbols-outlined text-[20px] animate-spin">sync</span> جاري الحفظ...`;
        saveButton.disabled = true;

        setTimeout(() => {
          saveButton.innerHTML = `<span class="material-symbols-outlined text-[20px]">done_all</span> تم الحفظ بنجاح!`;
          saveButton.classList.remove('bg-primary-container');
          saveButton.classList.add('bg-tertiary');
          
          setTimeout(() => {
            saveButton.innerHTML = originalContent;
            saveButton.classList.remove('bg-tertiary');
            saveButton.classList.add('bg-primary-container');
            saveButton.disabled = false;
          }, 2000);
        }, 800);
      });
    }
  </script>
</div></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><span class="font-headline-sm text-headline-sm text-primary font-bold">دوائي</span><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
