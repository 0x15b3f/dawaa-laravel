<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\PharmacyStock;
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

        $pharmacies = Pharmacy::where('is_open', true)->orderByDesc('rating')->take(3)->get();

        return view('pages.landing', [
            'pharmacies' => $pharmacies,
        ]);
    }

    public function patientHome(Request $request)
    {
        $user = $request->user();
        $orders = $user->orders()->with(['pharmacy', 'items'])->latest()->take(4)->get();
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

        $threshold = PharmacyStock::LOW_STOCK_THRESHOLD;

        $incoming = $pharmacy->orders()->with(['patient', 'items'])->latest()->take(5)->get();
        $lowStock = $pharmacy->stocks()->with('medicine')
            ->where('quantity', '<=', $threshold)->orderBy('quantity')->take(5)->get();

        $deliveredOrders = $pharmacy->orders()->where('status', 'delivered')->get();
        $totalOrders = $pharmacy->orders()->count();

        $arabicDays = ['Sun' => 'الأحد', 'Mon' => 'الإثنين', 'Tue' => 'الثلاثاء', 'Wed' => 'الأربعاء',
            'Thu' => 'الخميس', 'Fri' => 'الجمعة', 'Sat' => 'السبت'];

        $week = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $week[] = [
                'label' => ($arabicDays[$day->format('D')] ?? $day->format('D')) . ' ' . $day->format('d/m'),
                'count' => $pharmacy->orders()->whereDate('created_at', $day)->count(),
            ];
        }
        $weekMax = max(1, max(array_column($week, 'count')));

        $avgPrep = $deliveredOrders->isEmpty() ? null : (int) round($deliveredOrders->avg(
            fn ($order) => $order->created_at->diffInMinutes($order->updated_at)
        ));

        return view('pages.pharmacy-dashboard', [
            'pharmacy' => $pharmacy,
            'pharmacist' => $request->user(),
            'incoming' => $incoming,
            'lowStock' => $lowStock,
            'lowStockThreshold' => $threshold,
            'newOrders' => $pharmacy->orders()->where('status', 'new')->count(),
            'deliveredToday' => $pharmacy->orders()->where('status', 'delivered')->whereDate('updated_at', today())->count(),
            'completionRate' => $totalOrders ? (int) round($deliveredOrders->count() / $totalOrders * 100) : 0,
            'salesTotal' => $deliveredOrders->sum('total'),
            'stockCount' => $pharmacy->stocks()->count(),
            'medsThisMonth' => Medicine::where('created_at', '>=', now()->startOfMonth())->count(),
            'prescriptionsToday' => Prescription::whereDate('created_at', today())->count(),
            'week' => $week,
            'weekMax' => $weekMax,
            'avgPrep' => $avgPrep,
        ]);
    }

    public function adminDashboard()
    {
        $counts = [
            'patients' => User::where('role', 'patient')->count(),
            'doctors' => User::where('role', 'doctor')->count(),
            'pharmacies' => User::where('role', 'pharmacy')->count(),
            'orders' => Order::count(),
            'prescriptions' => Prescription::count(),
            'medicines' => Medicine::count(),
        ];

        $recentOrders = Order::with(['patient', 'pharmacy'])->latest()->take(6)->get();
        $recentPrescriptions = Prescription::with(['doctor', 'patient', 'items'])->latest()->take(6)->get();

        $stream = $recentOrders->map(fn ($order) => ['type' => 'order', 'at' => $order->created_at, 'model' => $order])
            ->concat($recentPrescriptions->map(fn ($prescription) => ['type' => 'prescription', 'at' => $prescription->created_at, 'model' => $prescription]))
            ->sortByDesc('at')->take(6)->values();

        $hourly = [];
        for ($i = 11; $i >= 0; $i--) {
            $slot = now()->subHours($i);
            $from = $slot->copy()->startOfHour();
            $to = $slot->copy()->endOfHour();
            $hourly[] = [
                'label' => dw_date($slot, 'H:00'),
                'count' => Order::whereBetween('created_at', [$from, $to])->count()
                    + Prescription::whereBetween('created_at', [$from, $to])->count(),
            ];
        }

        return view('pages.admin-dashboard', [
            'counts' => $counts,
            'recentOrders' => $recentOrders,
            'recentPrescriptions' => $recentPrescriptions,
            'stream' => $stream,
            'hourly' => $hourly,
            'hourlyMax' => max(1, max(array_column($hourly, 'count'))),
            'prescriptionsToday' => Prescription::whereDate('created_at', today())->count(),
            'ordersToday' => Order::whereDate('created_at', today())->count(),
            'citiesCount' => Pharmacy::whereNotNull('city')->distinct()->count('city'),
            'completionRate' => $counts['orders'] ? (int) round(Order::where('status', 'delivered')->count() / $counts['orders'] * 100) : 0,
        ]);
    }
}
