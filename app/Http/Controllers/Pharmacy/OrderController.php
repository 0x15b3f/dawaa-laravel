<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Prescription;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private const ALLOWED = [
        'new' => ['review', 'rejected'],
        'review' => ['preparing', 'rejected'],
        'preparing' => ['ready', 'rejected'],
        'ready' => ['delivered'],
    ];

    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy, 404);

        $status = $request->query('status');

        $groups = ['processing' => ['review', 'preparing']];

        $orders = $pharmacy->orders()->with(['patient', 'items'])
            ->when($status, function ($query) use ($status, $groups) {
                return isset($groups[$status])
                    ? $query->whereIn('status', $groups[$status])
                    : $query->where('status', $status);
            })
            ->latest()->paginate(10)->withQueryString();

        $counts = [
            'all' => $pharmacy->orders()->count(),
            'new' => $pharmacy->orders()->where('status', 'new')->count(),
            'processing' => $pharmacy->orders()->whereIn('status', ['review', 'preparing'])->count(),
            'ready' => $pharmacy->orders()->where('status', 'ready')->count(),
            'delivered' => $pharmacy->orders()->where('status', 'delivered')->count(),
        ];

        $deliveredToday = $pharmacy->orders()->where('status', 'delivered')
            ->whereDate('updated_at', today())->count();

        $prescriptions = Prescription::with(['doctor', 'patient', 'items'])
            ->whereIn('status', ['sent', 'review', 'ready'])
            ->latest()->take(10)->get();

        return view('pages.pharmacy-orders', [
            'pharmacy' => $pharmacy,
            'orders' => $orders,
            'prescriptions' => $prescriptions,
            'status' => $status,
            'counts' => $counts,
            'deliveredToday' => $deliveredToday,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy && $order->pharmacy_id === $pharmacy->id, 403);

        $data = $request->validate([
            'status' => ['required', 'string', 'in:review,preparing,ready,delivered,rejected'],
        ]);

        $allowed = self::ALLOWED[$order->status] ?? [];
        if (! in_array($data['status'], $allowed, true)) {
            return back()->with('error', 'لا يمكن نقل الطلب من «' . dw_status_label($order->status) . '» إلى «' . dw_status_label($data['status']) . '».');
        }

        $order->setStatus($data['status'], 'تحديث من بوابة الصيدلية', $request->user()->id);

        Notification::create([
            'user_id' => $order->patient_id,
            'title' => 'تحديث حالة الطلب #' . $order->code,
            'body' => 'الحالة الجديدة: ' . dw_status_label($data['status']) . '.',
            'kind' => 'order',
        ]);

        return back()->with('status', 'تم تحديث حالة الطلب #' . $order->code . ' إلى ' . dw_status_label($data['status']) . '.');
    }
}
