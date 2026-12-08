@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"on-tertiary-container":"#dbd8d7","secondary-fixed-dim":"#ffb4ab","tertiary":"#474646","primary":"#93000b","surface-tint":"#b91c1c","on-background":"#1a1c1d","surface":"#f9f9fa","surface-variant":"#e2e2e3","primary-fixed":"#ffdad6","error":"#ba1a1a","surface-container-highest":"#e2e2e3","inverse-primary":"#ffb4ab","surface-container-low":"#f3f3f4","surface-container":"#eeeeef","on-tertiary-fixed":"#1c1b1b","surface-bright":"#f9f9fa","on-primary-container":"#ffcdc7","secondary-container":"#de2e2c","on-surface-variant":"#5b403d","tertiary-container":"#5f5e5e","on-secondary":"#ffffff","tertiary-fixed-dim":"#c8c6c5","tertiary-fixed":"#e5e2e1","on-tertiary":"#ffffff","surface-container-high":"#e8e8e9","on-secondary-container":"#fffbff","on-primary-fixed-variant":"#93000b","secondary-fixed":"#ffdad6","inverse-on-surface":"#f0f1f2","surface-dim":"#dadadb","background":"#f9f9fa","primary-container":"#b91c1c","surface-container-lowest":"#ffffff","outline-variant":"#e4beb9","on-tertiary-fixed-variant":"#474746","inverse-surface":"#2f3132","on-secondary-fixed-variant":"#93000d","on-secondary-fixed":"#410002","secondary":"#b90c17","on-primary-fixed":"#410002","outline":"#8f6f6c","on-error":"#ffffff","on-primary":"#ffffff","primary-fixed-dim":"#ffb4ab","on-surface":"#1a1c1d","error-container":"#ffdad6","on-error-container":"#93000a"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"space-md":"1rem","space-xs":"0.25rem","gutter-mobile":"1rem","margin-mobile":"1.25rem","space-xl":"2.5rem","space-sm":"0.5rem","margin":"3rem","space-lg":"1.5rem","gutter":"1.5rem"},"fontFamily":{"label-md":["Cairo"],"body-sm":["Cairo"],"display-lg-mobile":["Cairo"],"display-lg":["Cairo"],"headline-sm":["Cairo"],"headline-lg-mobile":["Cairo"],"label-sm":["Cairo"],"label-lg":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"headline-md":["Cairo"],"body-md":["Cairo"]},"fontSize":{"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}]}}}}</script>
@endpush

@section('content')
<aside class="fixed right-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col"><div class="h-20 px-space-lg flex items-center gap-space-sm bg-surface-container-low"><div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-on-primary font-headline-md text-headline-md shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><span class="material-symbols-outlined text-[24px]">local_pharmacy</span></div><div class="flex flex-col"><span class="font-headline-sm text-headline-sm text-primary tracking-tight leading-tight">دوائي</span><span class="font-label-sm text-label-sm text-on-surface-variant font-normal">بوابة الإدارة المركزية</span></div></div><div class="px-space-md py-space-sm"><div class="px-space-sm py-space-xs font-label-sm text-label-sm text-outline uppercase tracking-wider">الوحدات الإدارية</div></div><nav class="px-space-sm space-y-1" data-active-classes="bg-primary-container text-on-primary font-label-lg rounded-xl shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]"><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="overview" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>لوحة التحكم المركزية</span></a><a aria-current="page" class="flex items-center gap-space-sm px-space-md py-3 transition-all bg-primary-container text-on-primary font-label-lg rounded-xl shadow-[0_2px_8px_-2px_rgba(23,23,23,0.04)]" data-path="users" href="/admin/users"><span class="material-symbols-outlined text-[20px]">group</span><span>إدارة المستخدمين</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="pharmacies" href="/pharmacy/inventory"><span class="material-symbols-outlined text-[20px]">medication</span><span>الصيدليات والمخزون</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="licensing" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">verified</span><span>التراخيص والاعتماد</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="audit-logs" href="/pharmacy/reports"><span class="material-symbols-outlined text-[20px]">analytics</span><span>تقارير النظام والنشاط</span></a><a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl font-label-lg text-label-lg text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all" data-path="settings" href="/admin/dashboard"><span class="material-symbols-outlined text-[20px]">tune</span><span>إعدادات المنصة</span></a></nav></div><div class="p-space-md bg-surface-container-low"><div class="bg-surface-container-lowest p-space-sm rounded-xl flex items-center justify-between shadow-[0_1px_4px_-1px_rgba(23,23,23,0.02)]"><div class="flex items-center gap-space-sm"><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div><div class="flex flex-col"><span class="font-label-sm text-label-sm text-on-surface line-clamp-1">المهندس أحمد حسن</span><span class="font-label-sm text-label-sm text-outline text-[10px]">مدير عام المنظومة</span></div></div><a class="p-space-xs rounded-lg text-error hover:bg-error-container hover:text-on-error-container transition-colors" data-path="login" href="/admin/dashboard" title="تسجيل الخروج"><span class="material-symbols-outlined text-[20px]">logout</span></a></div></div></aside><div class="pr-72 flex flex-col min-h-screen"><header class="fixed top-0 right-72 left-0 h-20 bg-surface/90 backdrop-blur-xl z-40 shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="h-20 w-full px-space-lg flex items-center justify-between"><div class="flex items-center gap-space-md"><div class="flex items-center gap-space-sm px-space-md py-1.5 rounded-full bg-surface-container-lowest shadow-[0_1px_4px_-1px_rgba(23,23,23,0.02)]"><span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span><span class="font-label-sm text-label-sm text-on-surface-variant">الخوادم تعمل بكفاءة 99.98% • الربط مع الشراء الموحد  نشط</span></div></div><div class="flex items-center gap-space-md"><button class="relative p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">notifications</span><span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-primary-container ring-2 ring-surface-container-lowest"></span></button><button class="p-space-sm rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"><span class="material-symbols-outlined text-[22px]">shield_with_heart</span></button><a class="flex items-center gap-space-xs px-space-md py-2 rounded-xl font-label-md text-label-md text-primary bg-primary-fixed hover:bg-primary-container hover:text-on-primary transition-all" data-path="login" href="/admin/dashboard"><span class="material-symbols-outlined text-[18px]">power_settings_new</span><span>تسجيل الخروج</span></a><div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center"><span class="material-symbols-outlined text-on-primary text-[18px]">person</span></div></div></div></header><main class="flex-1 pt-20 bg-background w-full px-space-lg py-space-lg"><div class="flex flex-col w-full">
<!-- Top Metrics Bar / Context strip -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-space-md mb-space-lg">
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">groups</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">إجمالي الحسابات النشطة</span>
<span class="font-headline-md text-headline-md text-on-surface">14,820</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">99.2% موثق</span>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">stethoscope</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">الكوادر الطبية المعتمدة</span>
<span class="font-headline-md text-headline-md text-on-surface">1,530</span>
</div>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
<span>وزارة الصحة المصرية</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[24px]">local_pharmacy</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">صيادلة ومنشآت متصلة</span>
<span class="font-headline-md text-headline-md text-on-surface">840</span>
</div>
</div>
<div class="flex items-center gap-1 text-on-surface-variant font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full bg-emerald-600"></span>
<span>الشراء الموحد نشط</span>
</div>
</div>
<div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-700">
<span class="material-symbols-outlined text-[24px]">pending_actions</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">طلبات التحقق المعلقة</span>
<span class="font-headline-md text-headline-md text-amber-700">18</span>
</div>
</div>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">تتطلب فحصاً</span>
</div>
</div>
<!-- Header & Primary Controls -->
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md mb-space-lg">
<div class="flex flex-col">
<div class="flex items-center gap-space-xs mb-1">
<span class="px-2 py-0.5 rounded-md bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">بوابة التحكم الإداري (RBAC)</span>
<span class="text-outline-variant">•</span>
<span class="text-outline font-label-sm text-label-sm">امتثال وزارة الصحة والسكان وهيئة الدواء المصرية &amp; وزارة الصحة المصرية</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">إدارة المستخدمين وتوزيع الصلاحيات</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">التحكم الكامل بحسابات المرضى، الكوادر الطبية المصرحة، والصيادلة المعتمدين، وضبط أذونات الوصول والامتثال الطبي السريري.</p>
</div>
<!-- Actions Group -->
<div class="flex flex-wrap items-center gap-space-sm">
<button class="flex items-center gap-2 px-space-md py-3 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-lg text-label-lg shadow-sm transition-all">
<span class="material-symbols-outlined text-[20px] text-primary">file_download</span>
<span>تصدير السجل (Excel / CSV)</span>
</button>
<button class="flex items-center gap-2 px-space-md py-3 rounded-xl bg-surface-container-lowest text-on-surface hover:bg-surface-container font-label-lg text-label-lg shadow-sm transition-all">
<span class="material-symbols-outlined text-[20px] text-on-surface-variant">tune</span>
<span>تحديث الأذونات الجماعية</span>
</button>
<button class="flex items-center gap-2 px-space-lg py-3 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary transition-all">
<span class="material-symbols-outlined text-[20px]">person_add</span>
<span>+ إنشاء حساب مستخدم / كادر جديد</span>
</button>
</div>
</div>
<!-- Filters, Role Segmented Tabs & Search Bar -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md mb-space-lg">
<!-- Role Tabs -->
<div class="flex flex-wrap items-center gap-2 pb-space-md mb-space-md bg-surface-container-low p-1.5 rounded-xl">
<button class="flex items-center gap-2 px-space-md py-2 rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg shadow-sm transition-all">
<span>الكل</span>
<span class="px-2 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm">14,820</span>
</button>
<button class="flex items-center gap-2 px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-lowest/60 font-label-lg text-label-lg transition-all">
<span>المرضى والمستفيدون</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm">12,450</span>
</button>
<button class="flex items-center gap-2 px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-lowest/60 font-label-lg text-label-lg transition-all">
<span>الأطباء والاستشاريون</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm">1,530</span>
</button>
<button class="flex items-center gap-2 px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-lowest/60 font-label-lg text-label-lg transition-all">
<span>الصيادلة والمنشآت</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm">840</span>
</button>
<button class="flex items-center gap-2 px-space-md py-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-lowest/60 font-label-lg text-label-lg transition-all">
<span>مدراء النظام والمشرفون</span>
<span class="px-2 py-0.5 rounded-full bg-surface-container-highest text-on-surface font-label-sm text-label-sm">6</span>
</button>
</div>
<!-- Filter Inputs Grid -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-sm items-center">
<!-- Search Input -->
<div class="lg:col-span-6 relative">
<span class="material-symbols-outlined text-outline absolute right-3.5 top-1/2 -translate-y-1/2 text-[20px]">search</span>
<input class="w-full h-12 pr-11 pl-4 rounded-xl bg-surface-container-low text-on-surface placeholder:text-outline font-body-sm text-body-sm focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" placeholder="ابحث بالاسم، رقم الهوية الوطنية/الإقامة، رقم الترخيص المهني، أو البريد الإلكتروني..." type="text"/>
</div>
<!-- Account Status Filter -->
<div class="lg:col-span-3">
<select class="w-full h-12 px-4 rounded-xl bg-surface-container-low text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary-container cursor-pointer transition-all">
<option value="">جميع حالات الحساب</option>
<option value="active">نشط وموثق مع نفاذ</option>
<option value="pending">بانتظار التحقق من الترخيص (وزارة الصحة المصرية)</option>
<option value="suspended">موقوف مؤقتاً للمراجعة</option>
<option value="revoked">ملغي / غير صالح</option>
</select>
</div>
<!-- Region Filter -->
<div class="lg:col-span-2">
<select class="w-full h-12 px-4 rounded-xl bg-surface-container-low text-on-surface font-label-lg text-label-lg focus:outline-none focus:ring-2 focus:ring-primary-container cursor-pointer transition-all">
<option value="">كافة المناطق</option>
<option value="mansoura">المنصورة</option>
<option value="cairo">القاهرة والجيزة</option>
<option value="alex">الإسكندرية والساحل</option>
<option value="assiut">أسيوط والصعيد</option>
<option value="other">مناطق أخرى</option>
</select>
</div>
<!-- Reset / Filter button -->
<div class="lg:col-span-1 flex gap-1">
<button class="w-full h-12 flex items-center justify-center rounded-xl bg-surface-container-low hover:bg-surface-container text-on-surface transition-colors" title="إعادة تعيين الفلاتر">
<span class="material-symbols-outlined text-[20px]">filter_alt_off</span>
</button>
</div>
</div>
</div>
<!-- Main Content Layout (Table + Side RBAC Matrix) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-space-lg mb-space-lg">
<!-- Comprehensive Data Table Area (9 cols on xl) -->
<div class="xl:col-span-9 flex flex-col">
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden">
<!-- Table Actions Toolbar -->
<div class="p-space-md flex flex-wrap items-center justify-between gap-space-sm bg-surface-container-lowest">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-headline-sm text-on-surface">سجل الكوادر والمستفيدين</span>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">6 مستخدمين محددين للمعاينة السريعة</span>
</div>
<div class="flex items-center gap-space-xs text-outline font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-emerald-600">verified</span>
<span>الربط اللحظي مع مركز المعلومات الوطني نشط</span>
</div>
</div>
<!-- Desktop Table -->
<div class="overflow-x-auto">
<table class="w-full text-right border-collapse">
<thead>
<tr class="bg-surface-container-low text-on-surface-variant font-label-md text-label-md">
<th class="p-4 w-12 text-center">
<input class="w-4 h-4 rounded text-primary-container focus:ring-0 cursor-pointer accent-primary" type="checkbox"/>
</th>
<th class="p-4">المستخدم والبيانات المهنية</th>
<th class="p-4">الدور الوظيفي</th>
<th class="p-4">نطاق الصلاحيات الممنوحة</th>
<th class="p-4">حالة الاعتماد</th>
<th class="p-4 text-center">الإجراءات</th>
</tr>
</thead>
<tbody class="divide-y divide-surface-container font-body-sm text-body-sm text-on-surface">
<!-- Row 1: Doctor (Approved) -->
@forelse($users as $row)
<tr class="border-t border-outline-variant/40">
<td class="p-4 text-center"><input class="w-4 h-4 rounded accent-primary" type="checkbox"></td>
<td class="p-4">
<div class="font-label-lg text-label-lg text-on-surface">{{ $row->name }}</div>
<div class="font-label-sm text-label-sm text-on-surface-variant" dir="ltr">{{ $row->email ?? $row->phone }}</div>
<div class="font-label-sm text-label-sm text-on-surface-variant">{{ $row->license_no ? 'ترخيص: ' . $row->license_no : '' }}</div>
</td>
<td class="p-4 font-body-sm text-body-sm">{{ dw_role_label($row->role) }}</td>
<td class="p-4 font-body-sm text-body-sm text-on-surface-variant">{{ $row->phone ?? '—' }}</td>
<td class="p-4">
<span class="px-2 py-1 rounded-full border font-label-sm text-label-sm {{ dw_status_class($row->status) }}">{{ dw_status_label($row->status) }}</span>
</td>
<td class="p-4 text-center">
<form method="POST" action="{{ route('admin.users.status', $row) }}" class="flex items-center justify-center gap-1">
@csrf
@method('PATCH')
<select class="px-2 py-1 rounded-lg bg-surface-container-low font-label-sm" name="status">
@foreach(['active' => 'نشط', 'pending' => 'بانتظار التحقق', 'suspended' => 'موقوف'] as $value => $label)
<option value="{{ $value }}" @selected($row->status === $value)>{{ $label }}</option>
@endforeach
</select>
<button class="px-2 py-1 rounded-lg bg-primary-container text-on-primary font-label-sm" type="submit">تحديث</button>
</form>
</td>
</tr>
@empty
<tr><td class="p-6 text-center font-body-md text-on-surface-variant" colspan="6">لا يوجد مستخدمون مطابقون.</td></tr>
@endforelse
>
</tbody>
</table>
</div>
<!-- Table Footer / Pagination -->
<div class="p-space-md bg-surface-container-lowest flex flex-col sm:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md text-on-surface-variant font-label-sm text-label-sm">
<span>عرض <strong class="text-on-surface">1 إلى 6</strong> من إجمالي <strong class="text-on-surface">14,820</strong> مستخدم</span>
<span class="text-outline-variant">•</span>
<div class="flex items-center gap-2">
<span>عرض في الصفحة:</span>
<select class="h-8 px-2 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm focus:outline-none">
<option value="6">6</option>
<option selected="" value="25">25</option>
<option value="50">50</option>
<option value="100">100</option>
</select>
</div>
</div>
<!-- Page Navigation -->
<div class="flex items-center gap-1.5">
<button class="w-9 h-9 rounded-lg bg-surface-container text-outline flex items-center justify-center hover:bg-surface-container-high transition-colors disabled:opacity-40" disabled="" title="الصفحة السابقة">
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
<button class="w-9 h-9 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm font-bold shadow-sm">1</button>
<button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-colors">2</button>
<button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-colors">3</button>
<span class="px-1 text-outline font-label-sm text-label-sm">...</span>
<button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface hover:bg-surface-container-high font-label-sm text-label-sm transition-colors">2,470</button>
<button class="w-9 h-9 rounded-lg bg-surface-container text-on-surface flex items-center justify-center hover:bg-surface-container-high transition-colors" title="الصفحة التالية">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
</button>
</div>
</div>
</div>
</div>
<!-- Side RBAC Matrix Panel (3 cols on xl) -->
<div class="xl:col-span-3 flex flex-col gap-space-md">
<!-- Role-Based Permissions Summary Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md">
<div class="flex items-center justify-between mb-space-sm">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[20px] text-primary">admin_panel_settings</span>
<span class="font-headline-sm text-headline-sm text-on-surface">مصفوفة الصلاحيات (RBAC)</span>
</div>
<span class="px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">v3.4</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-md leading-relaxed">
          دليل الأذونات السريرية والتنظيمية المطبقة عبر بوابات الأطباء، المرضى، والصيدليات ومطابقتها لسياسات هيئة الدواء المصرية.
        </p>
<!-- Roles Accordion / List -->
<div class="space-y-space-sm">
<!-- Doctor Role -->
<div class="p-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between mb-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">stethoscope</span>
<span class="font-label-md text-label-md text-on-surface font-bold">صلاحيات الطبيب</span>
</div>
<span class="w-2 h-2 rounded-full bg-emerald-600" title="فعال"></span>
</div>
<ul class="text-on-surface-variant font-label-sm text-label-sm space-y-1">
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>مراجعة السجل الطبي والتشخيص السريري</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>اعتماد الأدوية المقيدة والمخدرة</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>تنبيهات التداخلات الدوائية والحساسية</span>
</li>
</ul>
</div>
<!-- Pharmacist Role -->
<div class="p-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between mb-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-secondary">local_pharmacy</span>
<span class="font-label-md text-label-md text-on-surface font-bold">صلاحيات الصيدلي</span>
</div>
<span class="w-2 h-2 rounded-full bg-emerald-600" title="فعال"></span>
</div>
<ul class="text-on-surface-variant font-label-sm text-label-sm space-y-1">
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>إدارة كميات المخزون والربط مع الشراء الموحد</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>تأكيد الصرف الفعلي ومطابقة الباركود</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>التواصل السريري مع الطبيب المعالج</span>
</li>
</ul>
</div>
<!-- Patient Role -->
<div class="p-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between mb-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-outline">person</span>
<span class="font-label-md text-label-md text-on-surface font-bold">صلاحيات المريض</span>
</div>
<span class="w-2 h-2 rounded-full bg-emerald-600" title="فعال"></span>
</div>
<ul class="text-on-surface-variant font-label-sm text-label-sm space-y-1">
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>خصوصية البيانات وإدارة الموافقات</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>طلب التوصيل واختيار الصيدلية المعتمدة</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>استعراض الفواتير وسجل الجرعات</span>
</li>
</ul>
</div>
<!-- Admin Role -->
<div class="p-space-sm rounded-xl bg-surface-container-low">
<div class="flex items-center justify-between mb-1.5">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">security</span>
<span class="font-label-md text-label-md text-on-surface font-bold">صلاحيات المشرف العام</span>
</div>
<span class="w-2 h-2 rounded-full bg-emerald-600" title="فعال"></span>
</div>
<ul class="text-on-surface-variant font-label-sm text-label-sm space-y-1">
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>مراقبة النزاهة وسجلات التدقيق (Audit Trails)</span>
</li>
<li class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[14px] text-emerald-600">check</span>
<span>تجميد الحسابات أو تعديل الأدوار المتقدمة</span>
</li>
</ul>
</div>
</div>
<button class="w-full mt-space-md py-2.5 rounded-xl bg-surface-container text-on-surface hover:bg-surface-container-high font-label-md text-label-md transition-colors flex items-center justify-center gap-1.5">
<span class="material-symbols-outlined text-[18px]">rule_folder</span>
<span>تعديل سياسات الصلاحيات العامة</span>
</button>
</div>
<!-- Quick Security Audit Widget -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md">
<div class="flex items-center gap-2 mb-space-sm">
<span class="material-symbols-outlined text-[20px] text-primary">verified_user</span>
<span class="font-headline-sm text-headline-sm text-on-surface">فحص التراخيص والتوثيق</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant mb-space-sm">
          تزامن فوري مع قواعد بيانات هيئة التخصصات ووزارة التجارة (واثق).
        </p>
<!-- Mini Progress / Stats -->
<div class="space-y-space-sm">
<div>
<div class="flex justify-between font-label-sm text-label-sm mb-1">
<span class="text-on-surface">أطباء موثقون بالكامل</span>
<span class="font-bold text-emerald-700">98.8%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-emerald-600 rounded-full" style="width: 98.8%"></div>
</div>
</div>
<div>
<div class="flex justify-between font-label-sm text-label-sm mb-1">
<span class="text-on-surface">صيدليات مربوطة بنظام الشراء الموحد</span>
<span class="font-bold text-primary">100%</span>
</div>
<div class="w-full h-2 rounded-full bg-surface-container overflow-hidden">
<div class="h-full bg-primary rounded-full" style="width: 100%"></div>
</div>
</div>
</div>
<div class="mt-space-md pt-space-sm bg-surface-container-low p-space-sm rounded-xl flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px]">notifications_active</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-semibold">تنبيه انتهاء تراخيص:</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">3 كوادر ستنتهي صلاحية ترخيصهم خلال 14 يوماً.</span>
</div>
</div>
</div>
</div>
</div>
</div></main><footer class="w-full bg-surface-container-low py-space-md px-space-lg shadow-[0_1px_8px_rgba(0,0,0,0.04)]"><div class="flex flex-col md:flex-row items-center justify-between gap-space-md"><div class="flex flex-wrap items-center gap-space-md text-on-surface-variant font-label-sm text-label-sm"><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">security</span>معايير الأمن السيبراني الصحي</span><span class="text-outline-variant">•</span><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">verified_user</span>الهيئة الوطنية للأمن السيبراني</span><span class="text-outline-variant">•</span><span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">sync</span>الربط مع منصة  وهيئة الدواء المصرية</span></div><div class="font-label-sm text-label-sm text-outline">© 2025 منصة دوائي الطبية. جميع الحقوق محفوظة لوزارة الصحة والجهات المعنية.</div></div></footer></div>
@endsection
