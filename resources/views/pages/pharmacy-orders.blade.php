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
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ number_format($pharmacy->orders()->where('status','new')->count()) }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">بحاجة لإجراء عاجل</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">inventory_2</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ number_format($pharmacy->orders()->whereIn('status',['review','preparing'])->count()) }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">قيد التجهيز والتغليف</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">directions_bike</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ number_format($pharmacy->orders()->where('status','ready')->count()) }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">خرجت للتوصيل الفعلي</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-on-surface flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold">{{ number_format($deliveredToday) }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">مكتملة ومُسلّمة اليوم</span>
</div>
</div>
</div>
<!-- Navigation Filter Tabs -->
<div class="w-full flex items-center overflow-x-auto pb-space-xs gap-space-xs">
@php($tabBase = 'px-space-md py-space-sm rounded-xl font-label-lg text-label-lg font-bold transition-all whitespace-nowrap')
@php($tabOff = 'bg-surface-container text-on-surface-variant hover:text-on-surface')
@php($tabs = [
    ['key' => null, 'label' => 'الكل', 'count' => $counts['all']],
    ['key' => 'new', 'label' => 'طلبات جديدة بحاجة لاتخاذ إجراء', 'count' => $counts['new']],
    ['key' => 'processing', 'label' => 'قيد التجهيز والتغليف', 'count' => $counts['processing']],
    ['key' => 'ready', 'label' => 'خرج للتوصيل', 'count' => $counts['ready']],
    ['key' => 'delivered', 'label' => 'مكتملة', 'count' => $counts['delivered']],
])
@foreach($tabs as $tab)
<a class="{{ $tabBase }} {{ $status === $tab['key'] ? 'bg-primary-container text-on-primary shadow-sm' : $tabOff }}" href="{{ route('pharmacy.orders', array_filter(['status' => $tab['key']])) }}">{{ $tab['label'] }} ({{ number_format($tab['count']) }})</a>
@endforeach
</div>
<!-- Interactive Orders Workbench Split Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<h2 class="font-headline-sm text-headline-sm font-bold text-on-surface m-0">طلبات المرضى الواردة</h2>
@forelse($orders as $order)
<article class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md lg:p-space-lg flex flex-col gap-space-sm">
<div class="flex flex-wrap items-center justify-between gap-space-sm">
<div class="flex items-center gap-space-sm flex-wrap">
<span class="font-headline-sm text-headline-sm font-bold" dir="ltr">#{{ $order->code }}</span>
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[16px]">person</span><span>{{ $order->patient->name }}</span></div>
<div class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[16px]">schedule</span><span>{{ dw_date($order->created_at, 'Y-m-d h:i A') }}</span></div>
</div>
<span class="px-3 py-1 rounded-full border font-label-sm text-label-sm {{ dw_status_class($order->status) }}">{{ dw_status_label($order->status) }}</span>
</div>
<div class="flex flex-col gap-1">
@foreach($order->items as $item)
<div class="flex items-center justify-between font-body-sm text-body-sm text-on-surface-variant"><span>{{ $item->medicine_name }} × {{ $item->quantity }}</span><span>{{ dw_money($item->line_total) }}</span></div>
@endforeach
</div>
<div class="flex flex-wrap items-center justify-between gap-space-sm border-t border-outline-variant/40 pt-space-sm">
<span class="font-headline-sm text-headline-sm text-primary font-bold">{{ dw_money($order->total) }}</span>
<div class="flex flex-wrap items-center gap-2">
@php($next = ['new' => [['review','قبول للمراجعة'],['rejected','رفض']], 'review' => [['preparing','بدء التجهيز'],['rejected','رفض']], 'preparing' => [['ready','جاهز للصرف'],['rejected','رفض']], 'ready' => [['delivered','تأكيد التسليم']]][$order->status] ?? [])
@foreach($next as [$value, $label])
<form method="POST" action="{{ route('pharmacy.orders.status', $order) }}">
@csrf
@method('PATCH')
<input type="hidden" name="status" value="{{ $value }}">
<button class="px-space-md py-space-xs rounded-lg font-label-lg text-label-lg {{ $value === 'rejected' ? 'bg-rose-50 text-rose-700' : 'bg-primary-container text-on-primary' }}" type="submit">{{ $label }}</button>
</form>
@endforeach
@if(empty($next))
<span class="font-label-sm text-label-sm text-on-surface-variant">تم إغلاق هذا الطلب</span>
@endif
</div>
</div>
</article>
@empty
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg text-center font-body-md text-on-surface-variant">لا توجد طلبات واردة حالياً.</div>
@endforelse
<div>{{ $orders->links() }}</div>
</div>
<aside class="lg:col-span-4 flex flex-col gap-space-md">
<h2 class="font-headline-sm text-headline-sm font-bold text-on-surface m-0">الوصفات الطبية الواردة</h2>
@forelse($prescriptions as $rx)
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md flex flex-col gap-space-xs">
<div class="flex items-center justify-between">
<span class="font-label-lg text-label-lg font-bold" dir="ltr">{{ $rx->code }}</span>
<span class="px-2 py-1 rounded-full border font-label-sm text-label-sm {{ dw_status_class($rx->status) }}">{{ dw_status_label($rx->status) }}</span>
</div>
<div class="font-body-sm text-body-sm text-on-surface">{{ $rx->patient->name }} · {{ $rx->doctor->name }}</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">{{ $rx->diagnosis }}</div>
@foreach($rx->items as $item)
<div class="font-body-sm text-body-sm text-on-surface-variant">- {{ $item->medicine_name }} · {{ $item->dose }} · {{ $item->duration }}</div>
@endforeach
</div>
@empty
<div class="bg-surface-container-lowest rounded-2xl shadow-sm p-space-md text-center font-body-sm text-on-surface-variant">لا توجد وصفات واردة.</div>
@endforelse
</aside>
</div>>
</div>
</div>
<script>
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
