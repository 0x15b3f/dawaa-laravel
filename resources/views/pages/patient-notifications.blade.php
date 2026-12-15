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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="my-orders" href="/patient/orders">طلباتي</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 relative bg-primary-container text-on-primary font-bold rounded-xl" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()?->name ?: 'المريض' }}</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<div class="w-full max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-xl">
<!-- Top Interactive Header & Actions -->
<div class="relative overflow-hidden bg-surface-container-lowest rounded-xl p-space-lg shadow-sm mb-space-lg">
<div class="absolute -left-12 -top-12 w-48 h-48 bg-primary/5 rounded-full blur-2xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<!-- Title & Counter Meta -->
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shadow-sm shrink-0">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">notifications_active</span>
</div>
<div>
<div class="flex items-center gap-space-sm">
<h1 class="font-headline-md text-headline-md text-on-surface m-0">مركز الإشعارات والتنبيهات</h1>
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full font-label-sm text-label-sm bg-primary text-on-primary shadow-sm transition-all duration-300" id="unreadBadge">
                3 إشعارات جديدة
              </span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">
              متابعة دقيقة ومباشرة لطلباتك، وصفتك الطبية، والتنبيهات الدوائية المجدولة
            </p>
</div>
</div>
<!-- Mark as read & quick actions -->
<div class="flex items-center gap-space-sm self-start md:self-auto">
<button class="group flex items-center gap-space-xs px-space-md py-space-sm bg-surface-container-low hover:bg-surface-container-high rounded-xl font-label-lg text-label-lg text-on-surface transition-all duration-200" id="markAllReadBtn" type="button">
<span class="material-symbols-outlined text-[18px] text-primary transition-transform group-hover:scale-110">done_all</span>
<span>تحديد الكل كمقروء</span>
</button>
<button class="w-10 h-10 rounded-xl bg-surface-container-low hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors" title="إعدادات التنبيهات" type="button">
<span class="material-symbols-outlined text-[20px]">tune</span>
</button>
</div>
</div>
<!-- Filter Chips & Tabs -->
<div class="mt-space-lg flex items-center gap-space-xs overflow-x-auto pb-1" id="filterTabs">
<button class="filter-tab active-tab px-space-md py-space-sm rounded-xl font-label-lg text-label-lg transition-all duration-200 bg-primary-container text-on-primary font-bold shadow-sm whitespace-nowrap" data-filter="all" type="button">
          الكل (4)
        </button>
<button class="filter-tab px-space-md py-space-sm rounded-xl font-label-lg text-label-lg transition-all duration-200 bg-surface-container hover:bg-surface-container-high text-on-surface-variant whitespace-nowrap" data-filter="orders" type="button">
          إشعارات الطلبات (2)
        </button>
<button class="filter-tab px-space-md py-space-sm rounded-xl font-label-lg text-label-lg transition-all duration-200 bg-surface-container hover:bg-surface-container-high text-on-surface-variant whitespace-nowrap" data-filter="prescriptions" type="button">
          تنبيهات الأدوية والوصفات (2)
        </button>
</div>
</div>
<!-- Main Layout Grid: Notifications stream & Aside Summary -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Notifications List (Primary Column) -->
<div class="lg:col-span-8 flex flex-col gap-space-md" id="notificationsList">
<!-- Notification 1: Order In Progress (Unread) -->
@forelse($notifications as $n)
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg flex items-start justify-between gap-space-sm">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[26px]">{{ $n->kind === 'order' ? 'receipt_long' : ($n->kind === 'prescription' ? 'medication' : 'notifications') }}</span>
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface m-0">{{ $n->title }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0 mt-1">{{ $n->body }}</p>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ dw_date($n->created_at, 'Y-m-d h:i A') }}</span>
</div>
</div>
@if(! $n->read_at)
<span class="px-2 py-1 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm whitespace-nowrap">جديد</span>
@endif
</article>
@empty
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg text-center font-body-md text-body-md text-on-surface-variant">لا توجد إشعارات حالياً.</div>
@endforelse
<div class="mt-space-md">{{ $notifications->links() }}</div>
>
</div>
<!-- Right Aside / Clinical Companion & Quick Stats -->
<aside class="lg:col-span-4 flex flex-col gap-space-md">
<!-- Daily Medical Adherence Widget with inline SVG ring -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex items-center justify-between mb-space-md">
<h3 class="font-headline-sm text-headline-sm text-on-surface m-0">الالتزام الدوائي الأسبوعي</h3>
<span class="font-label-md text-label-md text-primary font-bold">ممتاز (85%)</span>
</div>
<div class="flex items-center gap-space-md">
<!-- Inline SVG Gauge Chart -->
<div class="relative w-20 h-20 shrink-0">
<svg class="w-full h-full -rotate-90" viewbox="0 0 36 36">
<path class="text-surface-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
<path class="text-primary-container" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="85, 100" stroke-linecap="round" stroke-width="3.5"></path>
</svg>
<div class="absolute inset-0 flex items-center justify-center font-label-lg text-label-lg font-bold text-on-surface">
                85%
              </div>
</div>
<div class="text-on-surface-variant font-body-sm text-body-sm">
              حافظت على أخذ 17 جرعة في مواعيدها من أصل 20 خلال هذا الأسبوع. واصل الالتزام للحصول على أفضل رعاية صحية.
            </div>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between bg-surface-container-low p-space-sm rounded-xl">
<div class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface">
<span class="material-symbols-outlined text-[18px] text-primary">alarm</span>
<span>الجرعة التالية: فيتامين د (09:00 م)</span>
</div>
<a class="font-label-sm text-label-sm text-primary font-bold hover:underline" href="/patient/home">جدولتي</a>
</div>
</div>
<!-- Pharmacy Delivery Fast Track -->
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<div class="flex items-center gap-space-sm mb-space-sm">
<div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface m-0">صيدلي منصة دوائي</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
            هل لديك أي استفسار طبي بشأن تعارض الأدوية أو الجرعات التي وردت في إشعاراتك؟ تواصل مباشرة مع الصيدلي المناوب.
          </p>
<a class="w-full flex items-center justify-center gap-space-xs py-space-sm bg-surface-container hover:bg-surface-container-high rounded-xl font-label-lg text-label-lg text-on-surface transition-colors" href="/patient/home">
<span class="material-symbols-outlined text-[18px] text-primary">chat</span>
<span>محادثة فورية مع الصيدلي</span>
</a>
</div>
<!-- Visual Health Tip Image Card -->
<div class="relative rounded-xl overflow-hidden shadow-sm group">
<div class="bg-cover bg-center w-full h-44 transition-transform duration-500 group-hover:scale-105" data-alt="A modern pharmaceutical consultation desk with clean medicinal bottles, stethoscope, soft ambient light, warm clinical aesthetic with deep crimson accents" style="background-image: url('{{ asset('assets/photo-placeholder.svg') }}')"></div>
<div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/50 to-transparent p-space-md flex flex-col justify-end text-inverse-on-surface">
<span class="font-label-sm text-label-sm text-primary-fixed-dim font-bold mb-1">نصيحة دوائي الموثوقة</span>
<p class="font-body-sm text-body-sm m-0 leading-snug">
              احرص دوماً على تخزين أدويتك بعيداً عن درجات الحرارة المرتفعة والرطوبة لضمان فاعلية المادة الفعالة.
            </p>
</div>
</div>
</aside>
</div>
</div>
</div>
<script>
  // Filter tabs interactive behavior
  const filterTabs = document.querySelectorAll('.filter-tab');
  const cards = document.querySelectorAll('.notification-card');
  const markAllBtn = document.getElementById('markAllReadBtn');
  const unreadBadge = document.getElementById('unreadBadge');

  function updateUnreadCount() {
    const unreadCount = document.querySelectorAll('.notification-card[data-status="unread"]').length;
    if (unreadCount > 0) {
      unreadBadge.textContent = `${unreadCount} إشعارات جديدة`;
      unreadBadge.classList.remove('hidden');
    } else {
      unreadBadge.textContent = 'لا توجد إشعارات جديدة';
      unreadBadge.classList.replace('bg-primary', 'bg-surface-container-high');
      unreadBadge.classList.replace('text-on-primary', 'text-on-surface-variant');
    }
  }

  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      filterTabs.forEach(t => {
        t.classList.remove('bg-primary-container', 'text-on-primary', 'font-bold', 'shadow-sm');
        t.classList.add('bg-surface-container', 'text-on-surface-variant');
      });
      tab.classList.add('bg-primary-container', 'text-on-primary', 'font-bold', 'shadow-sm');
      tab.classList.remove('bg-surface-container', 'text-on-surface-variant');

      const filter = tab.getAttribute('data-filter');
      cards.forEach(card => {
        if (filter === 'all' || card.getAttribute('data-category') === filter) {
          card.classList.remove('hidden');
        } else {
          card.classList.add('hidden');
        }
      });
    });
  });

  // Mark single as read
  document.querySelectorAll('.mark-single-read').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = e.target.closest('.notification-card');
      if (card) {
        card.setAttribute('data-status', 'read');
        const dot = card.querySelector('.unread-dot');
        if (dot) dot.remove();
        btn.remove();
        updateUnreadCount();
      }
    });
  });

  // Mark all as read
  if (markAllBtn) {
    markAllBtn.addEventListener('click', () => {
      cards.forEach(card => {
        card.setAttribute('data-status', 'read');
        const dot = card.querySelector('.unread-dot');
        if (dot) dot.remove();
        const singleBtn = card.querySelector('.mark-single-read');
        if (singleBtn) singleBtn.remove();
      });
      updateUnreadCount();
    });
  }
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
