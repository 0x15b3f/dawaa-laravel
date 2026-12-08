<?php

use Illuminate\Support\Carbon;

if (! function_exists('dw_date')) {
    /** تنسيق تاريخ سواء جاء من Eloquent أو نص من قاعدة البيانات. */
    function dw_date(mixed $value, string $format = 'Y-m-d'): string
    {
        if (! $value) {
            return '—';
        }
        try {
            return $value instanceof \DateTimeInterface
                ? $value->format($format)
                : Carbon::parse($value)->format($format);
        } catch (\Throwable) {
            return '—';
        }
    }
}

if (! function_exists('dw_money')) {
    function dw_money(mixed $value): string
    {
        return number_format((float) $value, 2) . ' ج.م';
    }
}

if (! function_exists('dw_status_label')) {
    function dw_status_label(?string $status): string
    {
        return [
            'new' => 'جديد - بانتظار مراجعة الصيدلي',
            'review' => 'قيد المراجعة',
            'preparing' => 'قيد التجهيز',
            'ready' => 'جاهز للصرف',
            'delivered' => 'تم التسليم',
            'rejected' => 'مرفوض',
            'cancelled' => 'ملغي',
            'sent' => 'مرسلة للصيدلية',
            'dispensed' => 'تم الصرف',
            'active' => 'نشط وموثق',
            'pending' => 'بانتظار التحقق',
            'suspended' => 'موقوف مؤقتاً',
        ][$status] ?? (string) $status;
    }
}

if (! function_exists('dw_status_class')) {
    function dw_status_class(?string $status): string
    {
        return [
            'new' => 'bg-amber-50 text-amber-700 border-amber-200',
            'sent' => 'bg-amber-50 text-amber-700 border-amber-200',
            'review' => 'bg-sky-50 text-sky-700 border-sky-200',
            'preparing' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'ready' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dispensed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
            'cancelled' => 'bg-neutral-100 text-neutral-600 border-neutral-200',
            'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            'suspended' => 'bg-rose-50 text-rose-700 border-rose-200',
        ][$status] ?? 'bg-neutral-100 text-neutral-600 border-neutral-200';
    }
}

if (! function_exists('dw_role_label')) {
    function dw_role_label(?string $role): string
    {
        return [
            'patient' => 'مريض',
            'doctor' => 'طبيب',
            'pharmacy' => 'صيدلية',
            'admin' => 'مسؤول النظام',
        ][$role] ?? (string) $role;
    }
}
