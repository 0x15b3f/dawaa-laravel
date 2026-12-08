<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public const PORTALS = ['patient', 'doctor', 'pharmacy', 'admin'];

    public function show(string $portal)
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->homeRoute());
        }

        return view("auth.{$portal}-login", ['portal' => $portal]);
    }

    public function login(Request $request, string $portal)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
        ], [], ['identifier' => 'بيانات الدخول', 'password' => 'كلمة المرور']);

        $identifier = trim($data['identifier']);
        $key = 'login:' . mb_strtolower($identifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 6)) {
            throw ValidationException::withMessages([
                'identifier' => 'محاولات دخول كثيرة. انتظر دقيقة ثم حاول مرة أخرى.',
            ]);
        }

        $query = User::query();
        if (str_contains($identifier, '@')) {
            $query->where('email', $identifier);
        } elseif (preg_match('/^01[0125][0-9]{8}$/', $identifier)) {
            $query->where('phone', $identifier);
        } else {
            $query->where('license_no', $identifier);
        }

        $user = $query->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'identifier' => 'بيانات الدخول غير صحيحة. تأكد من البريد أو رقم الهاتف أو رقم الترخيص وكلمة المرور.',
            ]);
        }

        if ($user->role !== $portal) {
            throw ValidationException::withMessages([
                'identifier' => 'هذا الحساب مسجل كـ«' . dw_role_label($user->role) . '» ولا يمكن استخدامه من بوابة ' . dw_role_label($portal) . '.',
            ]);
        }

        if (! $user->canLogin()) {
            throw ValidationException::withMessages([
                'identifier' => 'الحساب غير نشط حالياً. تواصل مع إدارة منصة دوائي.',
            ]);
        }

        RateLimiter::clear($key);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route($user->homeRoute()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('status', 'تم تسجيل الخروج بنجاح.');
    }
}
