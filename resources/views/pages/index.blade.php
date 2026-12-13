@extends('layouts.dawaa')


@section('content')
<main class="wrap"><header><h1><img src="{{ asset('assets/logo/dawaa-wordmark.svg') }}" alt="دوائي" style="height:56px;width:auto;display:block;margin:18px 24px 10px auto"/></h1><p>منصة إدارة توافر الأدوية والربط بين المرضى والأطباء والصيدليات</p></header><section class="grid"><a class="card" href="/register"><div class="ico">👤</div><h2>بوابة المريض</h2><p>إنشاء حساب أو الدخول إلى خدمات المريض</p></a><a class="card" href="/login/doctor"><div class="ico">🩺</div><h2>بوابة الطبيب</h2><p>الدخول إلى لوحة الطبيب والملفات الطبية</p></a><a class="card" href="/login/pharmacy"><div class="ico">💊</div><h2>بوابة الصيدلية</h2><p>إدارة المخزون والطلبات</p></a><a class="card" href="/login/admin"><div class="ico">🛡️</div><h2>بوابة الإدارة</h2><p>إدارة المستخدمين ومتابعة المنظومة</p></a></section><p class="hint">نسخة Frontend ة — التنقل بين الصفحات متاح، أما حفظ البيانات والتحقق الحقيقي فيتطلب Backend.</p></main>
@endsection
