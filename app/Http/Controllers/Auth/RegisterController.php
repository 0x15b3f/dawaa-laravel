<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\PatientProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function show()
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->homeRoute());
        }

        return view('auth.patient-register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'name' => 'الاسم بالكامل',
            'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف',
            'password' => 'كلمة المرور',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'role' => 'patient',
                'status' => 'active',
            ]);

            PatientProfile::create(['user_id' => $user->id]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'مرحباً بك في دوائي',
                'body' => 'تم إنشاء حسابك بنجاح. يمكنك الآن البحث عن الأدوية وطلبها من الصيدليات القريبة.',
                'kind' => 'account',
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.home')->with('status', 'تم إنشاء حسابك بنجاح، أهلاً بك في دوائي.');
    }
}
