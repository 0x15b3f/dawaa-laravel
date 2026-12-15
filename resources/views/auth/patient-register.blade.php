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
<img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" class="h-12 w-auto mb-space-sm" />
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
<form class="flex flex-col gap-4" id="registerForm" method="POST" action="{{ route('register.store') }}">
@csrf
@if($errors->any())
<div class="rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 font-body-sm leading-6" role="alert">{{ $errors->first() }}</div>
@endif
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="name">الاسم بالكامل</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="مثال: أحمد عبد الله"  required>
</div>
</div>
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="email">البريد الإلكتروني</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="email" required>
</div>
</div>
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="phone">رقم الهاتف</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="01012345678" pattern="01[0125][0-9]{8}" maxlength="11" inputmode="numeric" title="أدخل رقم موبايل مصري من 11 رقمًا يبدأ بـ 010 أو 011 أو 012 أو 015" required>
</div>
</div>
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="password">كلمة المرور</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="password" name="password" type="password" value="" placeholder="8 أحرف على الأقل" minlength="8" autocomplete="new-password" required>
</div>
</div>
<div class="flex flex-col gap-1 text-right">
<label class="font-label-lg text-label-lg text-on-surface" for="password_confirmation">تأكيد كلمة المرور</label>
<div class="relative flex items-center bg-surface-container-low rounded-xl px-4 h-12 focus-within:bg-surface-container-lowest focus-within:ring-2 focus-within:ring-primary-container/20 transition-all">
<input class="w-full bg-transparent border-none outline-none font-body-md text-body-md text-on-surface text-right" id="password_confirmation" name="password_confirmation" type="password" value="" placeholder="••••••••" minlength="8" autocomplete="new-password" required>
</div>
</div>
<button class="w-full mt-2 py-3.5 px-6 rounded-xl bg-primary-container text-on-primary font-headline-sm text-headline-sm font-semibold shadow-md hover:bg-secondary transition-all" type="submit">إنشاء الحساب</button>
<p class="text-center font-body-sm text-body-sm text-on-surface-variant">لديك حساب بالفعل؟ <a class="text-primary hover:underline" href="{{ route('login.portal', ['portal' => 'patient']) }}">سجّل الدخول</a></p>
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
</script>
<script>
  // يقبل رقم الموبايل بالأرقام العربية/الفارسية ويحذف المسافات والرموز أثناء الكتابة
  (function () {
    var field = document.getElementById('phone');
    if (!field) return;
    var map = {'٠':'0','١':'1','٢':'2','٣':'3','٤':'4','٥':'5','٦':'6','٧':'7','٨':'8','٩':'9',
               '۰':'0','۱':'1','۲':'2','۳':'3','۴':'4','۵':'5','۶':'6','۷':'7','۸':'8','۹':'9'};
    field.addEventListener('input', function () {
      var before = field.value;
      var caret = field.selectionStart === null ? before.length : field.selectionStart;
      var digitsBeforeCaret = before.slice(0, caret).replace(/[^0-9\u0660-\u0669\u06F0-\u06F9]/g, '').length;
      var cleaned = before.replace(/[\u0660-\u0669\u06F0-\u06F9]/g, function (ch) { return map[ch]; })
                          .replace(/[^0-9]/g, '');
      if (cleaned === before) return;
      field.value = cleaned;
      var pos = Math.min(digitsBeforeCaret, cleaned.length);
      field.setSelectionRange(pos, pos);
    });
  })();
</script>
</main>
@endsection
