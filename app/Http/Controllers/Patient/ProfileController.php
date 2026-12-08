<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load(['patientProfile', 'addresses']);

        return view('pages.patient-profile', [
            'user' => $user,
            'profile' => $user->patientProfile,
            'prescriptionsCount' => $user->prescriptionsAsPatient()->whereIn('status', ['sent', 'review', 'ready'])->count(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/', 'unique:users,phone,' . $user->id],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'allergies' => ['nullable', 'string', 'max:500'],
            'chronic_conditions' => ['nullable', 'string', 'max:500'],
        ], [], [
            'name' => 'الاسم بالكامل', 'phone' => 'رقم الهاتف', 'birth_date' => 'تاريخ الميلاد',
            'blood_type' => 'فصيلة الدم', 'allergies' => 'ملاحظات الحساسية',
        ]);

        $user->update(['name' => $data['name'], 'phone' => $data['phone']]);
        $user->patientProfile()->updateOrCreate(['user_id' => $user->id], [
            'birth_date' => $data['birth_date'] ?? null,
            'blood_type' => $data['blood_type'] ?? null,
            'allergies' => $data['allergies'] ?? null,
            'chronic_conditions' => $data['chronic_conditions'] ?? null,
        ]);

        return back()->with('status', 'تم تحديث بيانات الملف الشخصي.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['current_password' => 'كلمة المرور الحالية', 'password' => 'كلمة المرور الجديدة']);

        if (! Hash::check($data['current_password'], $request->user()->password)) {
            throw ValidationException::withMessages(['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
        }

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}
