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
<main class="w-full flex-1 flex flex-col justify-center items-center py-space-xl px-gutter-mobile"><div class="flex flex-col w-full items-center justify-center p-space-sm sm:p-space-md">
<!-- Subtle decorative ambient elements -->
<div class="fixed inset-0 pointer-events-none flex items-center justify-center overflow-hidden -z-10">
<div class="w-[600px] h-[600px] rounded-full bg-secondary-fixed/30 blur-3xl -top-40 -right-20 absolute"></div>
<div class="w-[500px] h-[500px] rounded-full bg-surface-container-high/60 blur-2xl -bottom-20 -left-20 absolute"></div>
</div>
<!-- Central Registration Card Container -->
<div class="w-full max-w-lg bg-surface-container-lowest rounded-2xl shadow-xl p-space-md sm:p-space-xl transition-all duration-300">
<!-- Brand Header -->
<div class="flex flex-col items-center text-center mb-space-lg">
<div class="w-20 h-20 mb-space-md rounded-2xl bg-surface-container-low flex items-center justify-center p-space-xs shadow-sm">
<img alt="شعار دوائي" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida/ALJJyrA31-B_woJRnOy7C7Zy_9lqkILwhRrcC1t5vEizfRqjBLB62zXaaroBIvqygI_Ruu5b6NbS5sULujkAmBzX-d_RdtV_NI2V4ec-UJVDGhyMeLJS0EyhFipgTBo1T72ulhxJAeIObFSTEtkPDA7P_Ih0B78X-qBejcMTjoxNBiqMXt8ZbqdNpP-aDH4--DWeGE9NQc0C9ZR0ZSsspYL2pMfUdHfRVCXd9pk9A-Qc2JnC"/>
</div>
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container/40 text-primary font-label-md text-label-md mb-space-xs">
<span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">health_and_safety</span>
<span>منصة الرعاية الدوائية الموثوقة</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight mt-space-xs">
        أنشئ حسابك في دوائي
      </h1>
<p class="font-body-md text-body-md text-tertiary mt-space-xs max-w-sm">
        انضم إلى شبكة دوائي للوصول السريع إلى الأدوية والصيدليات القريبة منك
      </p>
</div>
<!-- Registration Form -->
<form class="flex flex-col gap-space-md" id="registerForm" novalidate="" onsubmit="return false;">
<!-- Alert Box for feedback -->
<div class="hidden rounded-xl p-space-sm transition-all duration-300 flex items-center gap-space-sm" id="formAlert">
<span class="material-symbols-outlined text-lg flex-shrink-0" id="alertIcon"></span>
<span class="font-body-sm text-body-sm" id="alertMessage"></span>
</div>
<!-- Full Name Field -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5" for="fullName">
<span>الاسم بالكامل</span>
<span class="text-primary">*</span>
</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all duration-200">
<div class="absolute right-3.5 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-xl">person</span>
</div>
<input class="w-full bg-transparent pr-11 pl-4 py-3 font-body-md text-body-md text-on-surface placeholder:text-tertiary/60 outline-none rounded-xl" id="fullName" name="fullName" placeholder="مثال: أحمد عبد الله" required="" type="text"/>
</div>
</div>
<!-- Email Field -->
<div class="flex flex-col gap-1.5"><label class="font-label-lg text-label-lg text-on-surface" for="email">البريد الإلكتروني <span class="text-primary">*</span></label><input class="w-full bg-transparent px-4 py-3 font-body-md text-body-md text-on-surface outline-none rounded-xl" id="email" name="email" type="email" autocomplete="email" placeholder="name@@example.com" required /></div>
<!-- Phone Number Field -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5" for="phone">
<span>رقم الهاتف</span>
<span class="text-primary">*</span>
</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all duration-200">
<div class="absolute right-3.5 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-xl">call</span>
</div>
<input class="w-full bg-transparent text-right pr-11 pl-20 py-3 font-body-md text-body-md text-on-surface placeholder:text-tertiary/60 outline-none rounded-xl" dir="ltr" id="phone" name="phone" placeholder="01012345678" pattern="01[0125][0-9]{8}" inputmode="numeric" maxlength="11" title="أدخل رقم هاتف مصري صحيحًا من 11 رقمًا" required="" type="tel"/>
<div class="absolute left-3.5 flex items-center gap-1 pointer-events-none text-tertiary font-label-md text-label-md" dir="ltr">
<span>+20</span>
<span class="w-1.5 h-1.5 rounded-full bg-primary/40"></span>
</div>
</div>
</div>
<!-- Password Field -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5" for="password">
<span>كلمة المرور</span>
<span class="text-primary">*</span>
</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all duration-200">
<div class="absolute right-3.5 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-xl">lock</span>
</div>
<input class="w-full bg-transparent pr-11 pl-11 py-3 font-body-md text-body-md text-on-surface placeholder:text-tertiary/60 outline-none rounded-xl" id="password" name="password" placeholder="••••••••" required="" type="password"/>
<button aria-label="إظهار أو إخفاء كلمة المرور" class="absolute left-3.5 text-tertiary hover:text-on-surface transition-colors focus:outline-none" onclick="togglePasswordVisibility('password', 'passwordToggleIcon')" type="button">
<span class="material-symbols-outlined text-xl" id="passwordToggleIcon">visibility</span>
</button>
</div>
</div>
<!-- Confirm Password Field -->
<div class="flex flex-col gap-1.5">
<label class="font-label-lg text-label-lg text-on-surface flex items-center gap-1.5" for="confirmPassword">
<span>تأكيد كلمة المرور</span>
<span class="text-primary">*</span>
</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl focus-within:bg-surface-container-lowest focus-within:shadow-md transition-all duration-200">
<div class="absolute right-3.5 flex items-center pointer-events-none text-tertiary">
<span class="material-symbols-outlined text-xl">lock_reset</span>
</div>
<input class="w-full bg-transparent pr-11 pl-11 py-3 font-body-md text-body-md text-on-surface placeholder:text-tertiary/60 outline-none rounded-xl" id="confirmPassword" name="confirmPassword" placeholder="••••••••" required="" type="password"/>
<button aria-label="إظهار أو إخفاء تأكيد كلمة المرور" class="absolute left-3.5 text-tertiary hover:text-on-surface transition-colors focus:outline-none" onclick="togglePasswordVisibility('confirmPassword', 'confirmToggleIcon')" type="button">
<span class="material-symbols-outlined text-xl" id="confirmToggleIcon">visibility</span>
</button>
</div>
<!-- Real-time match hint -->
<span class="hidden text-xs font-body-sm transition-all pr-1" id="matchHint"></span>
</div>
<!-- Submit Button -->
<button class="w-full mt-space-sm py-3.5 px-space-lg rounded-xl bg-primary-container text-on-primary font-headline-sm text-headline-sm font-semibold shadow-md hover:bg-secondary hover:shadow-lg active:scale-[0.99] transition-all duration-200 flex items-center justify-center gap-2 group cursor-pointer" id="submitBtn" onclick="handleRegister()" type="submit">
<span>إنشاء الحساب</span>
<span class="material-symbols-outlined text-lg transition-transform group-hover:-translate-x-1 duration-200">arrow_forward</span>
</button>
</form>
<!-- Medical Trust Micro-Badge -->
<div class="mt-space-lg pt-space-md flex items-center justify-center gap-4 bg-surface-container-low/50 rounded-xl p-space-sm text-tertiary">
<div class="flex items-center gap-1.5 font-label-sm text-label-sm">
<span class="material-symbols-outlined text-primary text-base" style="font-variation-settings: 'FILL' 1;">verified_user</span>
<span>بيانات طبية مشفرة</span>
</div>
<span class="w-1 h-1 rounded-full bg-surface-variant"></span>
<div class="flex items-center gap-1.5 font-label-sm text-label-sm">
<span class="material-symbols-outlined text-primary text-base" style="font-variation-settings: 'FILL' 1;">local_pharmacy</span>
<span>ربط فوري بالصيدليات</span>
</div>
</div>
<!-- Switch to Login Link -->
<div class="mt-space-md text-center">
<p class="font-body-md text-body-md text-tertiary">
        لديك حساب بالفعل؟ 
        <a class="font-headline-sm text-headline-sm text-primary hover:text-secondary font-bold underline-offset-4 hover:underline transition-all mr-1 cursor-pointer inline-flex items-center gap-0.5" href="/login/patient" onclick="handleLoginRedirect(event)">
<span>تسجيل الدخول</span>
</a>
</p>
</div>
</div>
</div>
<script>
  function togglePasswordVisibility(fieldId, iconId) {
    const input = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    if (input.type === 'password') {
      input.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      input.type = 'password';
      icon.textContent = 'visibility';
    }
  }

  // Real-time verification for password matching
  const passwordField = document.getElementById('password');
  const confirmPasswordField = document.getElementById('confirmPassword');
  const matchHint = document.getElementById('matchHint');

  function checkPasswordMatch() {
    if (!confirmPasswordField.value) {
      matchHint.classList.add('hidden');
      return;
    }
    matchHint.classList.remove('hidden');
    if (passwordField.value === confirmPasswordField.value) {
      matchHint.textContent = 'كلمتا المرور متطابقتان';
      matchHint.className = 'block font-body-sm text-body-sm text-secondary pr-1 font-medium';
    } else {
      matchHint.textContent = 'كلمتا المرور غير متطابقتين بعد';
      matchHint.className = 'block font-body-sm text-body-sm text-error pr-1 font-medium';
    }
  }

  confirmPasswordField.addEventListener('input', checkPasswordMatch);
  passwordField.addEventListener('input', checkPasswordMatch);

  function showAlert(msg, isSuccess = false) {
    const alertBox = document.getElementById('formAlert');
    const alertIcon = document.getElementById('alertIcon');
    const alertMessage = document.getElementById('alertMessage');

    alertBox.classList.remove('hidden');
    if (isSuccess) {
      alertBox.className = 'rounded-xl p-space-sm transition-all duration-300 flex items-center gap-space-sm bg-surface-container text-on-surface shadow-sm';
      alertIcon.textContent = 'check_circle';
      alertIcon.style.color = '#B91C1C';
    } else {
      alertBox.className = 'rounded-xl p-space-sm transition-all duration-300 flex items-center gap-space-sm bg-error-container text-on-error-container shadow-sm';
      alertIcon.textContent = 'warning';
      alertIcon.style.color = '#93000a';
    }
    alertMessage.textContent = msg;
  }

  function handleRegister() {
    const fullName = document.getElementById('fullName').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const pass = passwordField.value;
    const confirmPass = confirmPasswordField.value;
    const submitBtn = document.getElementById('submitBtn');

    if (!fullName || fullName.split(/\s+/).length < 2) {
      showAlert('يرجى إدخال الاسم بالكامل (اسمين على الأقل)');
      document.getElementById('fullName').focus();
      return;
    }

    if (!/^[^\s@@]+@@[^\s@@]+\.[^\s@@]+$/.test(email)) {
      showAlert('يرجى إدخال بريد إلكتروني صحيح');
      document.getElementById('email').focus();
      return;
    }

    if (!/^01[0125][0-9]{8}$/.test(phone)) {
      showAlert('يرجى إدخال رقم هاتف مصري صحيح مكون من 11 رقمًا');
      document.getElementById('phone').focus();
      return;
    }

    if (!pass) {
      showAlert('يرجى تعيين كلمة المرور');
      passwordField.focus();
      return;
    }

    if (pass.length < 6) {
      showAlert('يجب أن تتكون كلمة المرور من 6 خانات على الأقل');
      passwordField.focus();
      return;
    }

    if (pass !== confirmPass) {
      showAlert('كلمتا المرور غير متطابقتين');
      confirmPasswordField.focus();
      return;
    }

    // Success State
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
      <span class="inline-block animate-spin w-5 h-5 rounded-full border-2 border-white border-t-transparent"></span>
      <span>جاري إنشاء الحساب...</span>
    `;

    setTimeout(() => {
      showAlert('تم إنشاء حسابك في دوائي بنجاح! جاري تحويلك...', true);
      submitBtn.innerHTML = `
        <span class="material-symbols-outlined text-lg">done_all</span>
        <span>مرحباً بك في دوائي</span>
      `;
      submitBtn.classList.remove('bg-primary-container');
      submitBtn.classList.add('bg-tertiary-container');

      setTimeout(() => {
        showAlert('محاكاة: تم تسجيل دخولك بنجاح ونقلك للصفحة الرئيسية لدوائي', true);
      }, 1600);
    }, 1200);
  }

  function handleLoginRedirect(e) {
    e.preventDefault();
    showAlert('جاري توجيهك إلى شاشة تسجيل الدخول...', true);
  }
</script></main>
@endsection
