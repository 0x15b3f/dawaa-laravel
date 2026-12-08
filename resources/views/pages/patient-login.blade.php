@extends('layouts.dawaa')

@section('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex flex-col justify-center items-center')
@push('head')
<script id="tailwind-config">tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      "colors": {
        "on-tertiary-container": "#dbd8d7",
        "secondary-fixed-dim": "#ffb4ab",
        "on-tertiary-fixed": "#1c1b1b",
        "surface-variant": "#e2e2e3",
        "surface": "#f9f9fa",
        "on-secondary-fixed-variant": "#93000d",
        "error": "#ba1a1a",
        "primary-container": "#b91c1c",
        "inverse-on-surface": "#f0f1f2",
        "surface-container-highest": "#e2e2e3",
        "on-surface": "#1a1c1d",
        "primary-fixed-dim": "#ffb4ab",
        "on-primary-fixed-variant": "#93000b",
        "secondary-fixed": "#ffdad6",
        "tertiary": "#474646",
        "on-secondary-container": "#fffbff",
        "primary-fixed": "#ffdad6",
        "inverse-primary": "#ffb4ab",
        "on-error": "#ffffff",
        "on-background": "#1a1c1d",
        "on-surface-variant": "#5b403d",
        "tertiary-fixed": "#e5e2e1",
        "secondary-container": "#de2e2c",
        "primary": "#93000b",
        "error-container": "#ffdad6",
        "tertiary-container": "#5f5e5e",
        "on-primary": "#ffffff",
        "secondary": "#b90c17",
        "on-tertiary": "#ffffff",
        "surface-container-high": "#e8e8e9",
        "outline": "#8f6f6c",
        "surface-tint": "#b91c1c",
        "outline-variant": "#e4beb9",
        "on-primary-container": "#ffcdc7",
        "surface-dim": "#dadadb",
        "inverse-surface": "#2f3132",
        "on-error-container": "#93000a",
        "tertiary-fixed-dim": "#c8c6c5",
        "surface-container": "#eeeeef",
        "on-secondary-fixed": "#410002",
        "background": "#f9f9fa",
        "surface-bright": "#f9f9fa",
        "on-primary-fixed": "#410002",
        "surface-container-lowest": "#ffffff",
        "on-tertiary-fixed-variant": "#474746",
        "surface-container-low": "#f3f3f4",
        "on-secondary": "#ffffff"
      },
      "borderRadius": {
        "DEFAULT": "0.25rem",
        "lg": "0.5rem",
        "xl": "0.75rem",
        "full": "9999px"
      },
      "spacing": {
        "space-xl": "2.5rem",
        "space-lg": "1.5rem",
        "space-sm": "0.5rem",
        "space-md": "1rem",
        "margin-mobile": "1.25rem",
        "margin": "3rem",
        "gutter": "1.5rem",
        "gutter-mobile": "1rem",
        "space-xs": "0.25rem"
      },
      "fontFamily": {
        "body-md": ["Cairo"],
        "label-md": ["Cairo"],
        "body-lg": ["Cairo"],
        "headline-md": ["Cairo"],
        "label-sm": ["Cairo"],
        "headline-lg": ["Cairo"],
        "headline-lg-mobile": ["Cairo"],
        "headline-sm": ["Cairo"],
        "body-sm": ["Cairo"],
        "label-lg": ["Cairo"],
        "display-lg-mobile": ["Cairo"],
        "display-lg": ["Cairo"]
      },
      "fontSize": {
        "body-md": ["16px", {"lineHeight": "26px", "fontWeight": "400"}],
        "label-md": ["12px", {"lineHeight": "18px", "fontWeight": "600"}],
        "body-lg": ["18px", {"lineHeight": "30px", "fontWeight": "500"}],
        "headline-md": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "label-sm": ["11px", {"lineHeight": "16px", "fontWeight": "700"}],
        "headline-lg": ["32px", {"lineHeight": "42px", "fontWeight": "700"}],
        "headline-lg-mobile": ["24px", {"lineHeight": "34px", "fontWeight": "700"}],
        "headline-sm": ["20px", {"lineHeight": "30px", "fontWeight": "600"}],
        "body-sm": ["14px", {"lineHeight": "22px", "fontWeight": "400"}],
        "label-lg": ["14px", {"lineHeight": "20px", "fontWeight": "600"}],
        "display-lg-mobile": ["30px", {"lineHeight": "40px", "fontWeight": "800"}],
        "display-lg": ["40px", {"lineHeight": "52px", "fontWeight": "800"}]
      }
    }
  }
}</script>
@endpush

@section('content')
<main class="w-full flex-1 flex flex-col justify-center items-center py-space-xl px-gutter-mobile"><div class="flex flex-col w-full items-center justify-center relative overflow-hidden py-space-md">
<!-- Subtle Ambient Glow -->
<div class="absolute -top-24 right-1/2 translate-x-1/2 w-96 h-96 bg-primary-fixed/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
<div class="absolute -bottom-24 left-1/3 w-80 h-80 bg-surface-container-high/40 rounded-full blur-2xl pointer-events-none -z-10"></div>
<!-- Central Card -->
<div class="w-full max-w-[480px] bg-surface-container-lowest rounded-xl shadow-xl shadow-on-surface/5 p-space-lg md:p-space-xl flex flex-col relative z-10">
<!-- Brand Identity Header -->
<div class="flex flex-col items-center text-center mb-space-lg">
<div class="relative w-16 h-16 rounded-xl bg-surface-container-low flex items-center justify-center p-space-xs shadow-sm mb-space-sm">
<img alt="شعار دوائي" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/>
</div>
<div class="flex items-center gap-space-xs mb-space-xs">
<span class="font-headline-md text-headline-md text-on-surface tracking-tight">دوائي</span>
<span class="font-label-md text-label-md text-primary bg-primary-fixed/30 px-space-xs py-0.5 rounded-full">Dawaa'i</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface mb-space-xs">مرحباً بعودتك</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-[340px]">
        أدخل بريدك الإلكتروني وكلمة المرور لمتابعة طلباتك الدوائية
      </p>
</div>
<!-- Alert / Toast Notification Container -->
<div class="hidden mb-space-md p-space-md rounded-lg text-body-sm font-body-sm transition-all duration-300" id="login-feedback"></div>
<!-- Login Form -->
<form class="flex flex-col gap-space-md" id="login-form" novalidate="" onsubmit="return false;">
<!-- Email Input Group -->
<div class="flex flex-col gap-space-xs text-right">
<label class="font-label-lg text-label-lg text-on-surface flex items-center justify-between" for="email-input">
<span>البريد الإلكتروني</span>
<span class="text-on-surface-variant font-label-md text-label-md">name@@example.com</span>
</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-space-md h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all duration-200"><span class="material-symbols-outlined text-outline select-none ml-space-sm text-[20px]">alternate_email</span><input autocomplete="email" class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline/60 text-right" dir="ltr" id="email-input" placeholder="name@@example.com" type="email" required/></div>
<p class="hidden font-label-sm text-label-sm text-error mt-0.5" id="email-error"></p>
</div>
<!-- Password Input Group -->
<div class="flex flex-col gap-space-xs text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="password-input">
          كلمة المرور
        </label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-space-md h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all duration-200">
<span class="material-symbols-outlined text-outline select-none ml-space-sm text-[20px]">lock</span>
<input autocomplete="current-password" class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface placeholder:text-outline/60 text-right tracking-widest focus:tracking-normal" id="password-input" placeholder="••••••••" type="password"/>
<button aria-label="تبديل إظهار كلمة المرور" class="p-space-xs text-outline hover:text-on-surface transition-colors focus:outline-none flex items-center justify-center" id="toggle-password" type="button">
<span class="material-symbols-outlined text-[20px] select-none" id="eye-icon">visibility</span>
</button>
</div>
<p class="hidden font-label-sm text-label-sm text-error mt-0.5" id="password-error"></p>
</div>
<!-- Remember Me & Forgot Password Row -->
<div class="flex items-center justify-between pt-space-xs">
<label class="flex items-center gap-space-xs cursor-pointer select-none">
<input class="w-5 h-5 rounded accent-primary-container cursor-pointer" id="remember-me" type="checkbox"/>
<span class="font-body-sm text-body-sm text-on-surface-variant hover:text-on-surface transition-colors">تذكرني</span>
</label>
<a class="font-label-lg text-label-lg text-primary hover:text-secondary-container transition-colors" href="/patient/home">
          نسيت كلمة المرور؟
        </a>
</div>
<!-- Submit Primary Button -->
<button class="w-full mt-space-sm h-12 bg-primary-container hover:bg-secondary-container active:scale-[0.99] text-on-primary font-headline-sm text-headline-sm rounded-xl shadow-md shadow-primary-container/20 flex items-center justify-center gap-space-xs transition-all duration-200" id="submit-btn" type="button">
<span id="btn-text">تسجيل الدخول</span>
<span class="material-symbols-outlined text-[20px] transition-transform group-hover:-translate-x-1" id="btn-icon">arrow_forward</span>
<div class="hidden w-5 h-5 rounded-full animate-spin border-2 border-on-primary border-t-transparent" id="btn-spinner"></div>
</button>
<!-- Security / Clinical Confidence Note -->
<div class="flex items-center justify-center gap-space-xs text-on-surface-variant/80 mt-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary">verified_user</span>
<span class="font-label-sm text-label-sm">اتصال مشفر وآمن وفق المعايير الطبية المعتمدة</span>
</div>
</form>
<!-- Account Creation Prompt Divider & Link -->
<div class="mt-space-lg pt-space-md flex flex-col items-center text-center bg-surface-container-low/50 -mx-space-lg md:-mx-space-xl -mb-space-lg md:-mb-space-xl p-space-md rounded-b-xl">
<div class="flex items-center gap-space-xs">
<span class="font-body-md text-body-md text-on-surface-variant">ليس لديك حساب؟</span>
<a class="font-headline-sm text-body-md text-primary hover:text-secondary-container transition-colors underline underline-offset-4 decoration-primary/40 hover:decoration-secondary-container" href="/register">
          إنشاء حساب جديد
        </a>
</div>
</div>
</div>
</div>
<script>
  (function() {
    const emailInput = document.getElementById('email-input');
    const passwordInput = document.getElementById('password-input');
    const togglePasswordBtn = document.getElementById('toggle-password');
    const eyeIcon = document.getElementById('eye-icon');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnIcon = document.getElementById('btn-icon');
    const btnSpinner = document.getElementById('btn-spinner');
    const feedbackBox = document.getElementById('login-feedback');
    const emailError = document.getElementById('email-error');
    const passwordError = document.getElementById('password-error');

    // Toggle Password Visibility
    togglePasswordBtn.addEventListener('click', function(e) {
      e.preventDefault();
      const isPassword = passwordInput.getAttribute('type') === 'password';
      if (isPassword) {
        passwordInput.setAttribute('type', 'text');
        eyeIcon.textContent = 'visibility_off';
      } else {
        passwordInput.setAttribute('type', 'password');
        eyeIcon.textContent = 'visibility';
      }
    });

    // Clear Errors on Input
    emailInput.addEventListener('input', function() {
      emailError.classList.add('hidden');
      emailError.textContent = '';
      clearFeedback();
    });

    passwordInput.addEventListener('input', function() {
      passwordError.classList.add('hidden');
      passwordError.textContent = '';
      clearFeedback();
    });

    function clearFeedback() {
      feedbackBox.className = 'hidden mb-space-md p-space-md rounded-lg text-body-sm font-body-sm transition-all duration-300';
      feedbackBox.textContent = '';
    }

    // Submit Validation & Simulation
    submitBtn.addEventListener('click', function(e) {
      e.preventDefault();
      clearFeedback();

      const email = emailInput.value.trim();
      const password = passwordInput.value;
      let hasError = false;

      // Email Validation
      if (!email) { emailError.textContent = 'يرجى إدخال البريد الإلكتروني'; emailError.classList.remove('hidden'); hasError = true; }
      else if (!/^[^\s@@]+@@[^\s@@]+\.[^\s@@]+$/.test(email)) { emailError.textContent = 'صيغة البريد الإلكتروني غير صحيحة'; emailError.classList.remove('hidden'); hasError = true; }

      // Password Validation
      if (!password) {
        passwordError.textContent = 'يرجى إدخال كلمة المرور';
        passwordError.classList.remove('hidden');
        hasError = true;
      } else if (password.length < 6) {
        passwordError.textContent = 'كلمة المرور يجب أن لا تقل عن 6 خانات';
        passwordError.classList.remove('hidden');
        hasError = true;
      }

      if (hasError) {
        return;
      }

      // Loading State
      submitBtn.disabled = true;
      btnText.textContent = 'جاري التحقق...';
      btnIcon.classList.add('hidden');
      btnSpinner.classList.remove('hidden');

      setTimeout(function() {
        // Success Mock
        btnSpinner.classList.add('hidden');
        btnText.textContent = 'تم الدخول بنجاح';
        submitBtn.classList.replace('bg-primary-container', 'bg-tertiary-container');

        feedbackBox.className = 'mb-space-md p-space-md rounded-lg text-body-sm font-body-sm bg-surface-container text-on-surface flex items-center gap-space-xs';
        feedbackBox.innerHTML = `
          <span class="material-symbols-outlined text-primary text-[20px]">check_circle</span>
          <span>أهلاً بك مجدداً في دوائي! جاري نقلك لملفك الطبي...</span>
        `;

        setTimeout(function() {
          btnText.textContent = 'تسجيل الدخول';
          btnIcon.classList.remove('hidden');
          submitBtn.disabled = false;
          submitBtn.classList.replace('bg-tertiary-container', 'bg-primary-container');
        }, 3000);

      }, 1200);
    });

  })();
</script></main>
@endsection
