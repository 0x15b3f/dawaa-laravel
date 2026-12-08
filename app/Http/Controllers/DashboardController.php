<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function landing()
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->homeRoute());
        }

        return view('pages.index');
    }

    public function patientHome(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with('pharmacy')->latest()->take(4)->get();
        $pharmacies = Pharmacy::where('is_open', true)->orderByDesc('rating')->take(3)->get();

        return view('pages.patient-home', [
            'orders' => $orders,
            'pharmacies' => $pharmacies,
            'activeOrders' => $user->orders()->whereNotIn('status', ['delivered', 'cancelled', 'rejected'])->count(),
            'prescriptionsCount' => $user->prescriptionsAsPatient()->count(),
            'unreadCount' => $user->notifications()->whereNull('read_at')->count(),
        ]);
    }

    public function doctorDashboard(Request $request)
    {
        $doctor = $request->user();
        $prescriptions = $doctor->prescriptionsAsDoctor()->with(['patient', 'items'])->latest()->take(6)->get();
        $patients = User::where('role', 'patient')
            ->whereIn('id', $doctor->prescriptionsAsDoctor()->select('patient_id'))
            ->with('patientProfile')
            ->take(6)->get();

        return view('pages.doctor-dashboard', [
            'prescriptions' => $prescriptions,
            'patients' => $patients,
            'todayCount' => $doctor->prescriptionsAsDoctor()->whereDate('created_at', today())->count(),
            'totalPatients' => $doctor->prescriptionsAsDoctor()->distinct('patient_id')->count('patient_id'),
        ]);
    }

    public function pharmacyDashboard(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy, 404);

        $incoming = $pharmacy->orders()->with('patient')->latest()->take(5)->get();
        $lowStock = $pharmacy->stocks()->with('medicine')->where('quantity', '<=', 10)->take(5)->get();

        return view('pages.pharmacy-dashboard', [
            'pharmacy' => $pharmacy,
            'incoming' => $incoming,
            'lowStock' => $lowStock,
            'newOrders' => $pharmacy->orders()->where('status', 'new')->count(),
            'todayOrders' => $pharmacy->orders()->whereDate('created_at', today())->count(),
            'salesTotal' => $pharmacy->orders()->where('status', 'delivered')->sum('total'),
            'stockCount' => $pharmacy->stocks()->count(),
        ]);
    }

    public function adminDashboard()
    {
        return view('pages.admin-dashboard', [
            'counts' => [
                'patients' => User::where('role', 'patient')->count(),
                'doctors' => User::where('role', 'doctor')->count(),
                'pharmacies' => User::where('role', 'pharmacy')->count(),
                'orders' => Order::count(),
                'prescriptions' => Prescription::count(),
                'medicines' => Medicine::count(),
            ],
            'recentOrders' => Order::with(['patient', 'pharmacy'])->latest()->take(6)->get(),
            'recentPrescriptions' => Prescription::with(['doctor', 'patient'])->latest()->take(6)->get(),
        ]);
    }
}
