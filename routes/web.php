<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Doctor\PatientController as DoctorPatientController;
use App\Http\Controllers\Patient\MedicineController;
use App\Http\Controllers\Patient\NotificationController;
use App\Http\Controllers\Patient\OrderController as PatientOrderController;
use App\Http\Controllers\Patient\ProfileController;
use App\Http\Controllers\Pharmacy\InventoryController;
use App\Http\Controllers\Pharmacy\OrderController as PharmacyOrderController;
use App\Http\Controllers\Pharmacy\ReportController;
use Illuminate\Support\Facades\Route;

// ---------- الصفحة العامة ----------
Route::get('/', [DashboardController::class, 'landing'])->name('landing');

// ---------- الحساب ----------
Route::get('/login/{portal}', [LoginController::class, 'show'])
    ->where('portal', 'patient|doctor|pharmacy|admin')->name('login.portal');
Route::post('/login/{portal}', [LoginController::class, 'login'])
    ->where('portal', 'patient|doctor|pharmacy|admin')->middleware('throttle:30,1')->name('login.attempt');
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:20,1')->name('register.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ---------- بوابة المريض ----------
Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
    Route::get('/home', [DashboardController::class, 'patientHome'])->name('home');
    Route::get('/search', [MedicineController::class, 'search'])->name('search');
    Route::get('/medicines/{medicine?}', [MedicineController::class, 'show'])->name('medicine');
    Route::get('/orders', [PatientOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/new', [PatientOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [PatientOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [PatientOrderController::class, 'show'])->name('orders.show');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read', [NotificationController::class, 'readAll'])->name('notifications.read');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});

// ---------- بوابة الطبيب ----------
Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'doctorDashboard'])->name('dashboard');
    Route::get('/patients', [DoctorPatientController::class, 'index'])->name('patients');
    Route::get('/patients/{patient}', [DoctorPatientController::class, 'record'])->name('patients.record');
    Route::post('/patients/{patient}/prescriptions', [DoctorPatientController::class, 'storePrescription'])->name('prescriptions.store');
});

// ---------- بوابة الصيدلية ----------
Route::middleware('role:pharmacy')->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pharmacyDashboard'])->name('dashboard');
    Route::get('/orders', [PharmacyOrderController::class, 'index'])->name('orders');
    Route::patch('/orders/{order}/status', [PharmacyOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::put('/inventory/{stock}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
});

// ---------- بوابة الإدارة ----------
Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/status', [AdminUserController::class, 'updateStatus'])->name('users.status');
});
