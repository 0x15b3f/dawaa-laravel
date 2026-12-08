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
<form class="space-y-6" id="pharmacyLoginForm" onsubmit="event.preventDefault(); handlePharmacyLogin();">
<!-- حقل رقم الترخيص الصيدلي -->
<div class="space-y-2">
<label class="block font-label-lg text-label-lg text-on-surface" for="pharmacyIdentifier">
            رقم الترخيص الصيدلي أو رقم الهاتف المعتمد
          </label>
<div class="relative rounded-xl bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
<div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-[20px]">badge</span>
</div>
<input class="w-full h-12 pr-11 pl-4 rounded-xl bg-transparent font-body-md text-body-md text-on-surface placeholder:text-outline/60 focus:outline-none transition-colors" dir="rtl" id="pharmacyIdentifier" name="pharmacyIdentifier" placeholder="مثال: PH-4491 أو 01234567890" required="" type="text"/>
</div>
<p class="font-label-sm text-label-sm text-tertiary flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">info</span>
            يجب أن يكون الترخيص مسجلاً ونشطاً في هيئة الدواء المصرية
          </p>
</div>
<!-- حقل كلمة المرور مع زر الإظهار والتبديل -->
<div class="space-y-2">
<div class="flex items-center justify-between">
<label class="block font-label-lg text-label-lg text-on-surface" for="passwordField">
              كلمة المرور المشفرة
            </label>
<a class="font-label-sm text-label-sm text-primary hover:text-secondary font-semibold transition-colors" href="/pharmacy/dashboard">
              نسيت كلمة المرور؟
            </a>
</div>
<div class="relative rounded-xl bg-surface-container-low focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all">
<div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-[20px]">lock</span>
</div>
<input class="w-full h-12 pr-11 pl-12 rounded-xl bg-transparent font-body-md text-body-md text-on-surface placeholder:text-outline/60 focus:outline-none transition-colors" dir="rtl" id="passwordField" name="password" placeholder="أدخل رمز المرور السري" required="" type="password"/>
<button aria-label="إظهار أو إخفاء كلمة المرور" class="absolute inset-y-0 left-0 pl-3.5 pr-2 flex items-center text-tertiary hover:text-on-surface transition-colors cursor-pointer" id="togglePasswordBtn" onclick="togglePasswordVisibility()" type="button">
<span class="material-symbols-outlined text-[20px]" id="passwordIcon">visibility</span>
</button>
</div>
</div>
<!-- خيارات إضافية: تذكر المنشأة -->
<div class="flex items-center justify-between pt-1">
<label class="flex items-center gap-3 cursor-pointer select-none group">
<div class="relative flex items-center justify-center">
<input checked="" class="peer sr-only" id="rememberFacility" type="checkbox"/>
<div class="w-5 h-5 rounded bg-surface-container peer-checked:bg-primary-container transition-colors flex items-center justify-center text-on-primary">
<span class="material-symbols-outlined text-[16px] scale-0 peer-checked:scale-100 transition-transform">check</span>
</div>
</div>
<span class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-surface transition-colors">
              تذكر هذه المنشأة على هذا الجهاز الآمن
            </span>
</label>
</div>
<!-- زر تسجيل الدخول الأساسي المستند لرمز الهوية الدوائية -->
<div class="pt-2">
<button class="w-full h-14 rounded-xl bg-primary-container hover:bg-secondary text-on-primary font-label-lg text-label-lg flex items-center justify-center gap-3 shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer group" id="loginSubmitBtn" type="submit">
<span>الدخول إلى بوابة الصيدلية</span>
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:-translate-x-1 duration-200">arrow_back</span>
</button>
</div>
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
