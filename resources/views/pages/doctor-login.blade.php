@extends('layouts.dawaa')

@section('body_class', 'bg-surface text-on-surface font-body-md text-body-md min-h-screen antialiased selection:bg-primary-fixed selection:text-on-primary-fixed flex items-center justify-center')
@push('head')
<script id="tailwind-config">tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "tertiary-container": "#5f5e5e", "surface-dim": "#dadadb", "surface": "#f9f9fa", "surface-variant": "#e2e2e3", "primary-container": "#b91c1c", "outline-variant": "#e4beb9", "on-secondary": "#ffffff", "on-tertiary-fixed-variant": "#474746", "inverse-on-surface": "#f0f1f2", "outline": "#8f6f6c", "on-tertiary-container": "#dbd8d7", "primary": "#93000b", "secondary-fixed-dim": "#ffb4ab", "on-secondary-container": "#fffbff", "tertiary-fixed-dim": "#c8c6c5", "primary-fixed": "#ffdad6", "on-error": "#ffffff", "surface-bright": "#f9f9fa", "secondary-container": "#de2e2c", "inverse-surface": "#2f3132", "on-primary-fixed-variant": "#93000b", "on-secondary-fixed-variant": "#93000d", "tertiary": "#474646", "on-surface": "#1a1c1d", "on-secondary-fixed": "#410002", "surface-container-high": "#e8e8e9", "on-surface-variant": "#5b403d", "on-error-container": "#93000a", "error": "#ba1a1a", "on-tertiary-fixed": "#1c1b1b", "on-primary": "#ffffff", "surface-container-lowest": "#ffffff", "secondary-fixed": "#ffdad6", "inverse-primary": "#ffb4ab", "background": "#f9f9fa", "on-primary-fixed": "#410002", "on-primary-container": "#ffcdc7", "error-container": "#ffdad6", "surface-container-highest": "#e2e2e3", "primary-fixed-dim": "#ffb4ab", "surface-container": "#eeeeef", "on-tertiary": "#ffffff", "tertiary-fixed": "#e5e2e1", "secondary": "#b90c17", "surface-container-low": "#f3f3f4", "on-background": "#1a1c1d", "surface-tint": "#b91c1c" }, "borderRadius": { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" }, "spacing": { "gutter-mobile": "1rem", "space-md": "1rem", "space-xl": "2.5rem", "margin": "3rem", "margin-mobile": "1.25rem", "space-lg": "1.5rem", "gutter": "1.5rem", "space-xs": "0.25rem", "space-sm": "0.5rem" }, "fontFamily": { "label-sm": ["Cairo"], "headline-md": ["Cairo"], "headline-lg": ["Cairo"], "label-lg": ["Cairo"], "display-lg": ["Cairo"], "headline-sm": ["Cairo"], "body-lg": ["Cairo"], "display-lg-mobile": ["Cairo"], "body-sm": ["Cairo"], "body-md": ["Cairo"], "label-md": ["Cairo"], "headline-lg-mobile": ["Cairo"] }, "fontSize": { "label-sm": ["11px", { "lineHeight": "16px", "fontWeight": "700" }], "headline-md": ["24px", { "lineHeight": "34px", "fontWeight": "700" }], "headline-lg": ["32px", { "lineHeight": "42px", "fontWeight": "700" }], "label-lg": ["14px", { "lineHeight": "20px", "fontWeight": "600" }], "display-lg": ["40px", { "lineHeight": "52px", "fontWeight": "800" }], "headline-sm": ["20px", { "lineHeight": "30px", "fontWeight": "600" }], "body-lg": ["18px", { "lineHeight": "30px", "fontWeight": "500" }], "display-lg-mobile": ["30px", { "lineHeight": "40px", "fontWeight": "800" }], "body-sm": ["14px", { "lineHeight": "22px", "fontWeight": "400" }], "body-md": ["16px", { "lineHeight": "26px", "fontWeight": "400" }], "label-md": ["12px", { "lineHeight": "18px", "fontWeight": "600" }], "headline-lg-mobile": ["24px", { "lineHeight": "34px", "fontWeight": "700" }] } } } };</script>
@endpush

@section('content')
<main class="w-full flex items-center justify-center p-space-md"><div class="flex flex-col w-full items-center justify-center py-space-lg px-gutter-mobile">
<!-- Subtle Ambient Glow Accent behind Card -->
<div class="relative w-full max-w-lg">
<div class="absolute -top-12 -right-12 w-64 h-64 bg-primary-container/5 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute -bottom-10 -left-10 w-56 h-56 bg-secondary-container/5 rounded-full blur-2xl pointer-events-none"></div>
<!-- Main Doctor Portal Card -->
<div class="relative bg-surface-container-lowest rounded-xl shadow-xl p-space-lg md:p-space-xl flex flex-col gap-space-lg">
<!-- Top Branding & Medical Verification Badge -->
<div class="flex flex-col items-center text-center gap-space-sm">
<!-- Platform Stethoscope Emblem -->
<div class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center text-primary mb-space-xs shadow-sm">
<span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">stethoscope</span>
</div>
<!-- Verified Authority Pill -->
<div class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-low text-primary-container rounded-full">
<span class="material-symbols-outlined text-[16px]">verified_user</span>
<span class="font-label-sm text-label-sm tracking-wide">بوابة الكادر الطبي المعتمد</span>
</div>
<!-- System Identification & Heading -->
<div class="mt-space-xs">
<div class="flex items-center justify-center gap-2 mb-1">
<img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-8 w-auto shrink-0" />
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
<span class="font-label-md text-label-md text-on-surface-variant tracking-wider uppercase">Dawaa'i Pro</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-extrabold tracking-tight">تسجيل دخول الطبيب</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-sm mt-1">
            أدخل بيانات الاعتماد الطبي المصرح بها للوصول إلى سجلات المرضى والوصفات الطبية المعتمدة
          </p>
</div>
</div>
<!-- Login Form Element -->
<form class="flex flex-col gap-space-md" id="doctor-login-form" onsubmit="event.preventDefault(); handleLoginSubmit();">
<!-- Input Field: Professional ID / License -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="doctor-identifier">
<span>رقم الترخيص المهني (وزارة الصحة المصرية) أو الجوال</span>
<span class="font-label-sm text-label-sm text-outline">مطلوب</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-12 pr-11 pl-4 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-xl outline-none shadow-sm transition-all focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container/20" id="doctor-identifier" name="identifier" placeholder="مثال: 88402 أو 01012345678" required="" type="text"/>
<span class="absolute right-3.5 text-on-surface-variant pointer-events-none flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">badge</span>
</span>
</div>
</div>
<!-- Input Field: Secure Password -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="doctor-password">
<span>كلمة المرور السرية</span>
<span class="font-label-sm text-label-sm text-outline">حساسة</span>
</label>
<div class="relative flex items-center">
<input class="w-full h-12 pr-11 pl-12 bg-surface-container-lowest text-on-surface font-body-md text-body-md rounded-xl outline-none shadow-sm transition-all focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary-container/20" id="doctor-password" name="password" placeholder="••••••••••••" required="" type="password"/>
<span class="absolute right-3.5 text-on-surface-variant pointer-events-none flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">lock</span>
</span>
<button class="absolute left-3 p-1.5 text-on-surface-variant hover:text-primary transition-colors flex items-center justify-center rounded-lg" id="toggle-password-btn" onclick="togglePasswordVisibility()" title="إظهار / إخفاء كلمة المرور" type="button">
<span class="material-symbols-outlined text-[20px]" id="password-icon">visibility</span>
</button>
</div>
</div>
<!-- Options: Remember Me & Forgot Password -->
<div class="flex items-center justify-between pt-1">
<label class="inline-flex items-center gap-2 cursor-pointer select-none">
<input class="w-5 h-5 rounded accent-primary-container cursor-pointer transition-all" id="remember-me" type="checkbox"/>
<span class="font-label-md text-label-md text-on-surface-variant">تذكر هذه المحطة</span>
</label>
<a class="font-label-md text-label-md text-primary font-semibold hover:underline" href="/doctor/dashboard">
            نسيت كلمة المرور؟
          </a>
</div>
<!-- Primary Action Button -->
<button class="w-full h-12 mt-2 bg-primary-container hover:bg-secondary text-on-primary font-label-lg text-label-lg font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2 group active:scale-[0.99]" id="submit-button" type="submit">
<span>الدخول إلى بوابة الطبيب</span>
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:-translate-x-1">arrow_back</span>
</button>
</form>
<!-- Trust & Regulatory Guarantee Bar -->
<div class="bg-surface-container-low rounded-xl p-space-sm flex items-start gap-3">
<span class="material-symbols-outlined text-primary text-[22px] shrink-0 mt-0.5" style="font-variation-settings: 'FILL' 1;">
          security
        </span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface font-bold">حماية مشفرة ومعتمدة طبيًا</span>
<span class="font-label-sm text-label-sm text-on-surface-variant leading-relaxed">
            اتصال آمن ومشفر وفق معايير الهيئة العامة للغذاء والدواء ومتطلبات الملف الصحي الوطني الموحد.
          </span>
</div>
</div>
<!-- Patient Portal Direct Link -->
<div class="text-center pt-space-xs border-t border-surface-variant/40">
<a class="inline-flex items-center gap-1.5 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/doctor/dashboard">
<span class="material-symbols-outlined text-[18px]">personal_injury</span>
<span>لست كادرًا طبيًا؟ العودة إلى بوابة المريض الرئيسية</span>
</a>
</div>
</div>
</div>
</div>
<script>
  function togglePasswordVisibility() {
    const passwordInput = document.getElementById('doctor-password');
    const passwordIcon = document.getElementById('password-icon');
    if (!passwordInput || !passwordIcon) return;

    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      passwordIcon.textContent = 'visibility_off';
    } else {
      passwordInput.type = 'password';
      passwordIcon.textContent = 'visibility';
    }
  }

  function handleLoginSubmit() {
    const btn = document.getElementById('submit-button');
    if (!btn) return;
    const initialText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `
      <span class="inline-block animate-spin material-symbols-outlined text-[20px]">progress_activity</span>
      <span>جارٍ التحقق من الاعتماد الطبي...</span>
    `;
    setTimeout(() => {
      btn.disabled = false;
      btn.innerHTML = initialText;
    }, 1800);
  }
</script></main>
@endsection
