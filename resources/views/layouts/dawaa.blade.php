<!doctype html>
<html dir="rtl" lang="ar">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="shell-type" content="web_standard">
<title>@yield('title', 'دوائي | رعاية صحية في متناول يدك')</title>
<link rel="icon" href="{{ asset('assets/logo/favicon.svg') }}" type="image/svg+xml">
<link rel="icon" href="{{ asset('assets/logo/favicon-32.png') }}" sizes="32x32" type="image/png">
<link rel="icon" href="{{ asset('assets/logo/favicon-192.png') }}" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('assets/logo/apple-touch-icon.png') }}">
<meta name="theme-color" content="#93000b">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style>
<script src="{{ asset('assets/js/tailwind.js') }}"></script>
@stack('head')
</head>
<body class="@yield('body_class', 'bg-background font-body-md text-body-md text-on-surface antialiased')">
@if(session('status'))
<div class="fixed top-24 left-1/2 -translate-x-1/2 z-[60] max-w-[560px] w-[92%] rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 shadow-lg text-center font-label-lg" role="status">{{ session('status') }}</div>
@endif
@if(session('error'))
<div class="fixed top-24 left-1/2 -translate-x-1/2 z-[60] max-w-[560px] w-[92%] rounded-xl border border-rose-200 bg-rose-50 text-rose-800 px-4 py-3 shadow-lg text-center font-label-lg" role="alert">{{ session('error') }}</div>
@endif
@yield('content')
@auth
<form id="dw-logout-form" method="POST" action="{{ url('/logout') }}" hidden>@csrf</form>
@endauth
@stack('scripts')
</body>
</html>
