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
<header class="fixed top-0 left-0 right-0 w-full z-50 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_4px_20px_-4px_rgba(23,23,23,0.05)]"><div class="h-20 max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin flex items-center justify-between"><div class="flex items-center gap-space-lg"><a class="flex items-center gap-space-sm group" href="/patient/home"><div class="flex flex-col"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" /><span class="font-label-sm text-label-sm text-on-surface-variant font-medium">رعاية صحية موثوقة</span></div></a><nav class="hidden md:flex items-center gap-space-xs" data-active-classes="bg-primary-container text-on-primary font-bold rounded-xl"><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="home" href="/patient/home">الرئيسية</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="search-medications" href="/patient/search">البحث عن دواء</a><a aria-current="page" class="px-space-md py-space-sm transition-all duration-200 bg-primary-container text-on-primary font-bold rounded-xl" data-path="my-orders" href="/patient/orders">طلباتي</a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 relative" data-path="notifications" href="/patient/notifications">الإشعارات<span class="inline-flex items-center justify-center mr-1 px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-primary-container text-on-primary align-middle">3</span></a><a class="px-space-md py-space-sm rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200" data-path="profile" href="/patient/profile">الملف الشخصي</a></nav></div><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm p-1 pr-3 pl-1 bg-surface-container-low rounded-full"><span class="hidden sm:inline font-label-md text-label-md text-on-surface font-semibold">{{ auth()->user()?->name ?: 'المريض' }}</span><div class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-label-md">م</div></div><button type="submit" form="dw-logout-form" title="تسجيل الخروج" aria-label="تسجيل الخروج" class="flex items-center gap-space-xs text-on-surface-variant hover:text-error hover:bg-error-container px-space-sm py-space-xs rounded-lg transition-colors font-label-md text-label-md cursor-pointer"><span class="material-symbols-outlined text-[20px]">logout</span><span class="hidden lg:inline">تسجيل الخروج</span></button></div></div></header><main class="w-full pt-20 bg-background min-h-[calc(100vh-140px)]"><div class="flex flex-col w-full">
<!-- Dynamic Atmospheric Underlay / Brand Pulse -->
<div class="max-w-[1280px] mx-auto w-full px-gutter-mobile lg:px-margin pt-space-md pb-space-xl">
<!-- Header Block with Quick Health Tracker Metric -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-lg">
<div class="flex flex-col gap-space-xs">
<div class="inline-flex items-center gap-space-xs text-primary font-label-md text-label-md">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span>سجل الوصفات والطلبات الصيدلانية</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface m-0 tracking-tight font-bold">طلباتي</h1>
<p class="font-body-md text-body-md text-on-surface-variant m-0 max-w-xl">
          تابع حالة طلبات الأدوية ومواعيد الاستلام.
        </p>
</div>
<!-- Quick Metrics Pill -->
<div class="flex items-center gap-space-sm bg-surface-container-lowest p-space-sm rounded-xl shadow-sm border-0 self-start md:self-auto">
<div class="px-space-md py-space-xs bg-surface-container-low rounded-lg text-center">
<span class="block font-label-sm text-label-sm text-on-surface-variant">الطلبات النشطة</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ auth()->user()->orders()->whereNotIn('status', ['delivered','cancelled','rejected'])->count() }}</span>
</div>
<div class="px-space-md py-space-xs bg-surface-container-low rounded-lg text-center">
<span class="block font-label-sm text-label-sm text-on-surface-variant">إجمالي الوصفات</span>
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ auth()->user()->prescriptionsAsPatient()->count() }}</span>
</div>
</div>
</div>
<!-- Filter Tabs Bar & Search / Sorting Utility -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-sm mb-space-lg flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<!-- Filter Nav -->
<div class="flex items-center gap-space-xs overflow-x-auto no-scrollbar py-0.5" id="order-tabs">
<button class="tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg transition-all duration-200 bg-primary-container text-on-primary font-bold shadow-sm whitespace-nowrap" data-filter="all" type="button">
          جميع الطلبات
          <span class="inline-flex items-center justify-center mr-1.5 px-1.5 py-0.2 rounded-full bg-white/20 text-on-primary text-label-sm font-semibold">{{ auth()->user()->orders()->count() }}</span>
</button>
<button class="tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all duration-200 whitespace-nowrap" data-filter="active" type="button">
          الطلبات الحالية / النشطة
          <span class="inline-flex items-center justify-center mr-1.5 px-1.5 py-0.2 rounded-full bg-surface-container-highest text-on-surface-variant text-label-sm font-semibold">{{ auth()->user()->orders()->whereNotIn('status', ['delivered','cancelled','rejected'])->count() }}</span>
</button>
<button class="tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all duration-200 whitespace-nowrap" data-filter="completed" type="button">
          الطلبات المكتملة
          <span class="inline-flex items-center justify-center mr-1.5 px-1.5 py-0.2 rounded-full bg-surface-container-highest text-on-surface-variant text-label-sm font-semibold">{{ auth()->user()->orders()->where('status', 'delivered')->count() }}</span>
</button>
<button class="tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all duration-200 whitespace-nowrap" data-filter="cancelled" type="button">
          الملغية
          <span class="inline-flex items-center justify-center mr-1.5 px-1.5 py-0.2 rounded-full bg-surface-container-highest text-on-surface-variant text-label-sm font-semibold">{{ auth()->user()->orders()->whereIn('status', ['cancelled','rejected'])->count() }}</span>
</button>
</div>
<!-- Action Search & Prescriptions Upload -->
<div class="flex items-center gap-space-sm">
<div class="relative w-full sm:w-64">
<input class="w-full h-10 pr-9 pl-4 rounded-lg bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-sm text-body-sm outline-none focus:ring-2 focus:ring-primary/20 transition-all" id="order-search" placeholder="ابحث برقم الطلب أو اسم الدواء..." type="text"/>
<span class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
</div>
<button class="h-10 px-space-md rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface font-label-lg text-label-lg flex items-center gap-space-xs transition-colors whitespace-nowrap">
<span class="material-symbols-outlined text-[18px]">tune</span>
<span class="hidden sm:inline">فرز</span>
</button>
</div>
</div>
<!-- Orders Feed Section -->
<div class="flex flex-col gap-space-md" id="orders-list">
<!-- CARD 1: ORD-9304 (Active / In-progress) -->
@forelse($orders as $order)
<article class="order-card group bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 p-space-md lg:p-space-lg flex flex-col gap-space-md relative overflow-hidden" data-status="{{ $order->status }}">
<div class="absolute top-0 right-0 left-0 h-1 {{ $order->status === 'delivered' ? 'bg-emerald-400' : ($order->status === 'rejected' ? 'bg-rose-400' : 'bg-amber-400') }}"></div>
<div class="flex flex-wrap items-center justify-between gap-space-sm pt-1">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-headline-sm text-headline-sm font-bold text-on-surface tracking-normal" dir="ltr">#{{ $order->code }}</span>
<span class="text-on-surface-variant font-body-sm text-body-sm">•</span>
<div class="flex items-center gap-1 text-on-surface-variant font-label-md text-label-md"><span class="material-symbols-outlined text-[16px]">schedule</span><span>{{ dw_date($order->created_at, 'Y-m-d h:i A') }}</span></div>
<span class="text-on-surface-variant font-body-sm text-body-sm">•</span>
<div class="flex items-center gap-1 text-on-surface-variant font-label-md text-label-md"><span class="material-symbols-outlined text-[16px]">storefront</span><span class="font-medium text-on-surface">{{ $order->pharmacy->name }}</span></div>
</div>
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border font-label-sm text-label-sm {{ dw_status_class($order->status) }}">{{ dw_status_label($order->status) }}</span>
</div>
<div class="flex flex-col gap-1">
@foreach($order->items as $item)
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant"><span>{{ $item->medicine_name }} × {{ $item->quantity }}</span><span>{{ dw_money($item->line_total) }}</span></div>
@endforeach
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm border-t border-outline-variant/40 pt-space-sm">
<div class="flex items-center gap-2"><span class="font-body-sm text-body-sm text-on-surface-variant">الإجمالي</span><span class="font-headline-sm text-headline-sm text-primary font-bold">{{ dw_money($order->total) }}</span></div>
<a class="inline-flex items-center gap-1 px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg" href="{{ route('patient.orders.show', $order) }}">تفاصيل الطلب<span class="material-symbols-outlined text-[18px]">arrow_back</span></a>
</div>
</article>
@empty
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg text-center font-body-md text-body-md text-on-surface-variant">لا توجد طلبات بعد. ابدأ بالبحث عن دواء واطلبه من صيدلية قريبة.</div>
@endforelse
<div class="mt-space-md">{{ $orders->links() }}</div>
>
</div>
<!-- Empty State Container (Hidden by default, shown via search/filter if 0 results) -->
<div class="hidden flex-col items-center justify-center p-space-xl bg-surface-container-lowest rounded-2xl shadow-sm text-center my-space-lg" id="empty-state">
<div class="w-16 h-16 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface-variant mb-space-md">
<span class="material-symbols-outlined text-[32px]">folder_off</span>
</div>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-surface mb-space-xs">لا توجد طلبات متطابقة</h3>
<p class="font-body-md text-body-md text-on-surface-variant max-w-sm mb-space-lg">
        لم يتم العثور على أي طلب في هذه الفئة أو وفق شروط البحث الحالية.
      </p>
<button class="px-space-lg py-2.5 rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold hover:bg-secondary transition-colors" onclick="resetFilters()">
        إعادة تعيين الفلاتر
      </button>
</div>
<!-- Support Banner at Bottom -->
<div class="mt-space-xl bg-gradient-to-l from-surface-container-lowest via-surface-container-low to-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shrink-0 shadow-xs">
<span class="material-symbols-outlined text-[26px]">support_agent</span>
</div>
<div class="flex flex-col">
<h4 class="font-body-lg text-body-lg font-bold text-on-surface m-0">هل تحتاج مساعدة بخصوص أحد طلباتك أو وصفتك؟</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant m-0">صيادلة منصة «دوائي» متاحون على مدار الساعة للرد على استفساراتك العلاجية.</p>
</div>
</div>
<button class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest text-primary border-0 font-label-lg text-label-lg font-bold hover:bg-surface-container-high transition-colors whitespace-nowrap shadow-xs">
        محادثة الصيدلي المناوب
      </button>
</div>
</div>
</div>
<script>
  (function() {
    const tabs = document.querySelectorAll('#order-tabs .tab-btn');
    const cards = document.querySelectorAll('#orders-list .order-card');
    const searchInput = document.getElementById('order-search');
    const emptyState = document.getElementById('empty-state');
    const ordersList = document.getElementById('orders-list');

    let currentFilter = 'all';

    function applyFilters() {
      const query = (searchInput.value || '').trim().toLowerCase();
      let visibleCount = 0;

      cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        const cardText = card.innerText.toLowerCase();

        const matchesStatus = (currentFilter === 'all') || (cardStatus === currentFilter);
        const matchesQuery = !query || cardText.includes(query);

        if (matchesStatus && matchesQuery) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        ordersList.classList.add('hidden');
      } else {
        emptyState.classList.add('hidden');
        ordersList.classList.remove('hidden');
      }
    }

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        tabs.forEach(t => {
          t.className = 'tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all duration-200 whitespace-nowrap';
        });
        tab.className = 'tab-btn px-space-md py-space-sm rounded-lg font-label-lg text-label-lg transition-all duration-200 bg-primary-container text-on-primary font-bold shadow-sm whitespace-nowrap';
        
        currentFilter = tab.getAttribute('data-filter');
        applyFilters();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', applyFilters);
    }

    window.resetFilters = function() {
      if (searchInput) searchInput.value = '';
      currentFilter = 'all';
      tabs[0].click();
    };
  })();
</script></main><footer class="w-full bg-surface-container-lowest shadow-[0_-2px_12px_rgba(23,23,23,0.03)]"><div class="max-w-[1280px] mx-auto px-gutter-mobile lg:px-margin py-space-lg flex flex-col sm:flex-row items-center justify-between gap-space-md text-center sm:text-right"><div class="flex items-center gap-space-sm"><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-6 w-auto shrink-0" /><span class="font-body-sm text-body-sm text-on-surface-variant">– رعاية صحية في متناول يدك</span></div><p class="font-body-sm text-body-sm text-on-surface-variant m-0">جميع الحقوق محفوظة © لمنصة دوائي - رعاية صحية في متناول يدك</p></div></footer>
@endsection
