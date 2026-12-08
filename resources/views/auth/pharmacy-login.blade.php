@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-on-surface antialiased selection:bg-primary-container selection:text-on-primary min-h-screen flex flex-col justify-center')
@push('head')
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{"colors":{"primary-fixed-dim":"#ffb4ab","inverse-primary":"#ffb4ab","error":"#ba1a1a","tertiary-fixed-dim":"#c8c6c5","on-secondary-fixed":"#410002","secondary-container":"#de2e2c","on-secondary-container":"#fffbff","surface-container-high":"#e8e8e9","inverse-on-surface":"#f0f1f2","on-tertiary-fixed-variant":"#474746","on-secondary":"#ffffff","outline":"#8f6f6c","surface":"#f9f9fa","on-error":"#ffffff","on-surface-variant":"#5b403d","on-primary-fixed-variant":"#93000b","on-surface":"#1a1c1d","secondary-fixed-dim":"#ffb4ab","surface-container-lowest":"#ffffff","on-background":"#1a1c1d","on-primary":"#ffffff","surface-bright":"#f9f9fa","on-tertiary":"#ffffff","background":"#f9f9fa","primary-fixed":"#ffdad6","on-tertiary-fixed":"#1c1b1b","surface-container":"#eeeeef","tertiary-fixed":"#e5e2e1","surface-container-highest":"#e2e2e3","on-secondary-fixed-variant":"#93000d","secondary":"#b90c17","primary-container":"#b91c1c","on-tertiary-container":"#dbd8d7","surface-variant":"#e2e2e3","surface-container-low":"#f3f3f4","inverse-surface":"#2f3132","secondary-fixed":"#ffdad6","on-error-container":"#93000a","outline-variant":"#e4beb9","primary":"#93000b","on-primary-fixed":"#410002","tertiary-container":"#5f5e5e","surface-tint":"#b91c1c","surface-dim":"#dadadb","on-primary-container":"#ffcdc7","tertiary":"#474646","error-container":"#ffdad6"},"borderRadius":{"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","full":"9999px"},"spacing":{"gutter":"1.5rem","space-md":"1rem","margin":"3rem","space-lg":"1.5rem","space-xs":"0.25rem","gutter-mobile":"1rem","space-xl":"2.5rem","margin-mobile":"1.25rem","space-sm":"0.5rem"},"fontFamily":{"label-sm":["Cairo"],"headline-sm":["Cairo"],"body-md":["Cairo"],"display-lg-mobile":["Cairo"],"label-md":["Cairo"],"body-sm":["Cairo"],"body-lg":["Cairo"],"headline-lg":["Cairo"],"display-lg":["Cairo"],"headline-lg-mobile":["Cairo"],"label-lg":["Cairo"],"headline-md":["Cairo"]},"fontSize":{"label-sm":["11px",{"lineHeight":"16px","fontWeight":"700"}],"headline-sm":["20px",{"lineHeight":"30px","fontWeight":"600"}],"body-md":["16px",{"lineHeight":"26px","fontWeight":"400"}],"display-lg-mobile":["30px",{"lineHeight":"40px","fontWeight":"800"}],"label-md":["12px",{"lineHeight":"18px","fontWeight":"600"}],"body-sm":["14px",{"lineHeight":"22px","fontWeight":"400"}],"body-lg":["18px",{"lineHeight":"30px","fontWeight":"500"}],"headline-lg":["32px",{"lineHeight":"42px","fontWeight":"700"}],"display-lg":["40px",{"lineHeight":"52px","fontWeight":"800"}],"headline-lg-mobile":["24px",{"lineHeight":"34px","fontWeight":"700"}],"label-lg":["14px",{"lineHeight":"20px","fontWeight":"600"}],"headline-md":["24px",{"lineHeight":"34px","fontWeight":"700"}]}}}}</script>
@endpush

@section('content')
<main class="w-full bg-background"><div class="flex flex-col w-full items-center justify-center py-8 px-4 sm:px-6 lg:px-8 relative min-h-[calc(100vh-4rem)]">
<!-- خلفية جمالية طبية ناعمة -->
<div class="absolute inset-0 overflow-hidden pointer-events-none -z-10">
<div class="absolute -top-32 right-1/4 w-96 h-96 bg-primary-fixed-dim/20 rounded-full blur-3xl"></div>
<div class="absolute -bottom-24 left-1/4 w-80 h-80 bg-surface-container-high/60 rounded-full blur-2xl"></div>
<div class="absolute top-1/2 left-10 w-64 h-64 bg-primary/5 rounded-full blur-xl"></div>
</div>
<div class="w-full max-w-xl mx-auto">
<!-- بطاقة الدخول المركزية الفاخرة بتصميم دقيق وهادئ -->
<div class="bg-surface-container-lowest rounded-xl shadow-xl p-8 sm:p-12 relative">
<!-- شارة الاعتماد الطبية العلوية -->
<div class="flex items-center justify-between mb-8">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary shadow-sm">
<span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">local_pharmacy</span>
</div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-headline-sm text-headline-sm text-on-surface font-bold tracking-tight">دوائي</span>
<span class="text-primary text-[10px] font-bold px-1.5 py-0.5 rounded bg-primary-fixed-dim/40 leading-none">PRO</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">بوابة الصيدليات المعتمدة</span>
</div>
</div>
<div class="flex items-center gap-1.5 px-3 py-1 bg-surface-container rounded-full text-tertiary">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant">الربط مباشر</span>
</div>
</div>
<!-- العناوين الرئيسية والوصف التوجيهي -->
<div class="mb-8">
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-2 font-bold">تسجيل دخول الصيدلية</h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          أدخل بيانات اعتماد صيدليتك المعتمدة لإدارة وتلبية طلبات المرضى ومزامنة المخزون الدوائي الفوري.
        </p>
</div>
<!-- نموذج الدخول -->
<form class="flex flex-col gap-4" id="login-form" method="POST" action="{{ route('login.attempt', ['portal' => 'pharmacy']) }}">
@csrf
@if($errors->any())
<div class="rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 font-body-sm leading-6" role="alert">{{ $errors->first() }}</div>
@endif
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="identifier">رقم الترخيص الصيدلي أو رقم الهاتف</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" placeholder="مثال: PH-4491 أو 01234567890" autocomplete="username" autofocus required>
</div>
</div>
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="password">كلمة المرور</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="password" name="password" type="password" value="" placeholder="••••••••" autocomplete="current-password" required>
</div>
</div>
<div class="flex items-center justify-between pt-1">
<label class="flex items-center gap-2 cursor-pointer select-none">
<input class="w-5 h-5 rounded accent-primary-container cursor-pointer" id="remember" name="remember" type="checkbox" value="1">
<span class="font-body-sm text-body-sm text-on-surface-variant">تذكرني</span>
</label>
<span class="font-label-md text-label-md text-on-surface-variant"></span>
</div>
<button class="w-full mt-2 h-12 bg-primary-container hover:bg-secondary text-on-primary font-headline-sm text-headline-sm rounded-xl shadow-md shadow-primary-container/20 flex items-center justify-center gap-2 transition-all" type="submit">الدخول إلى بوابة الصيدلية</button>
</form>
<!-- شريط التحقق والاعتماد الرسمي (هيئة الدواء المصرية & الشراء الموحد) -->
<div class="mt-8 pt-6 bg-surface-container-low rounded-xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm flex-shrink-0">
<span class="material-symbols-outlined text-[22px]">verified_user</span>
</div>
<div>
<p class="font-label-md text-label-md text-on-surface font-semibold">بنية ربط سحابية مشفرة</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">معتمدة من هيئة الدواء المصرية ونظام الشراء الموحد</p>
</div>
</div>
<!-- أوسمة التوثيق -->
<div class="flex items-center gap-2 self-end sm:self-auto">
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-surface-container-lowest font-label-sm text-label-sm text-tertiary">
<span class="material-symbols-outlined text-[14px] text-emerald-600">health_and_safety</span>
            تتبع موثوق
          </span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-surface-container-lowest font-label-sm text-label-sm text-tertiary">
<span class="material-symbols-outlined text-[14px] text-primary">security</span>
            256-bit
          </span>
</div>
</div>
<!-- الدعم السريع للصيادلة -->
<div class="mt-6 flex items-center justify-center gap-2 text-center">
<span class="material-symbols-outlined text-tertiary text-[18px]">support_agent</span>
<span class="font-body-sm text-body-sm text-on-surface-variant">تواجه صعوبة في مصادقة الترخيص؟</span>
<a class="font-label-sm text-label-sm text-primary hover:underline font-semibold" href="/pharmacy/dashboard">تواصل مع الدعم الطبي</a>
</div>
</div>
<!-- تذييل الشاشة للانتقال السلس للبوابات الأخرى -->
<div class="mt-8 text-center flex flex-col items-center gap-3">
<div class="flex items-center justify-center gap-2">
<span class="font-body-sm text-body-sm text-on-surface-variant">هل أنت مريض أو طبيب؟</span>
<a class="inline-flex items-center gap-1 font-label-lg text-label-lg text-primary hover:text-secondary font-bold transition-colors" href="/pharmacy/dashboard">
<span>العودة إلى البوابات الرئيسية</span>
<span class="material-symbols-outlined text-[16px]">open_in_new</span>
</a>
</div>
<p class="font-label-sm text-label-sm text-outline">
        منظومة دوائي الموحدة للرعاية الدوائية © 2025. جميع الحقوق محفوظة للمنشآت الصيدلانية المرخصة.
      </p>
</div>
</div>
</div>
<script>
  function togglePasswordVisibility() {
    const passwordInput = document.getElementById('passwordField');
    const passwordIcon = document.getElementById('passwordIcon');
    
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      passwordIcon.textContent = 'visibility_off';
    } else {
      passwordInput.type = 'password';
      passwordIcon.textContent = 'visibility';
    }
  }

  function handlePharmacyLogin() {
    const submitBtn = document.getElementById('loginSubmitBtn');
    const originalContent = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
      <div class="w-5 h-5 border-2 border-on-primary border-t-transparent rounded-full animate-spin"></div>
      <span>جارٍ التحقق من بيانات الاعتماد لدى هيئة الدواء المصرية...</span>
    `;
    
    setTimeout(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalContent;
      // محاكاة انتهاء التحقق
    }, 1800);
  }
</script></main>
@endsection
