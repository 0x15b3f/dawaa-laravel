<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\PatientProfile;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q'));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = User::query()
            ->when($term, fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('license_no', 'like', "%{$term}%")))
            ->when($role, fn ($q) => $q->where('role', $role))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(12)->withQueryString();

        return view('pages.admin-users', [
            'users' => $users,
            'term' => $term,
            'role' => $role,
            'status' => $status,
            'counts' => [
                'all' => User::count(),
                'patient' => User::where('role', 'patient')->count(),
                'doctor' => User::where('role', 'doctor')->count(),
                'pharmacy' => User::where('role', 'pharmacy')->count(),
                'admin' => User::where('role', 'admin')->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'role' => ['required', 'in:patient,doctor,pharmacy,admin'],
            'email' => ['nullable', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['nullable', 'regex:/^01[0125][0-9]{8}$/', 'unique:users,phone'],
            'license_no' => ['nullable', 'string', 'max:40', 'unique:users,license_no'],
            'password' => ['required', 'string', 'min:8'],
            'status' => ['required', 'in:active,pending,suspended'],
        ], [], [
            'name' => 'الاسم', 'role' => 'نوع الحساب', 'email' => 'البريد الإلكتروني',
            'phone' => 'رقم الهاتف', 'license_no' => 'رقم الترخيص', 'password' => 'كلمة المرور',
        ]);

        if (! $data['email'] && ! $data['phone'] && ! $data['license_no']) {
            return back()->withInput()->with('error', 'لازم بريد أو رقم هاتف أو رقم ترخيص واحد على الأقل للدخول.');
        }

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'], 'email' => $data['email'] ?? null, 'phone' => $data['phone'] ?? null,
                'license_no' => $data['license_no'] ?? null, 'password' => $data['password'],
                'role' => $data['role'], 'status' => $data['status'],
            ]);

            match ($data['role']) {
                'patient' => PatientProfile::create(['user_id' => $user->id]),
                'doctor' => Doctor::create(['user_id' => $user->id]),
                'pharmacy' => Pharmacy::create(['user_id' => $user->id, 'name' => $data['name'], 'phone' => $data['phone'] ?? null]),
                default => null,
            };
        });

        return back()->with('status', 'تم إنشاء حساب «' . $data['name'] . '» بدور ' . dw_role_label($data['role']) . '.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,pending,suspended'],
        ]);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'لا يمكنك تغيير حالة حسابك الحالي.');
        }

        $user->update(['status' => $data['status']]);

        return back()->with('status', 'تم تحديث حالة «' . $user->name . '» إلى ' . dw_status_label($data['status']) . '.');
    }
}
