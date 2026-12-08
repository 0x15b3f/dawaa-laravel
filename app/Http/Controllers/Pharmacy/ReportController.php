<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy, 404);

        $byStatus = $pharmacy->orders()
            ->select('status', DB::raw('count(*) as total'), DB::raw('sum(total) as amount'))
            ->groupBy('status')->get();

        $topMedicines = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.pharmacy_id', $pharmacy->id)
            ->select('order_items.medicine_name', DB::raw('sum(order_items.quantity) as qty'), DB::raw('sum(order_items.line_total) as amount'))
            ->groupBy('order_items.medicine_name')
            ->orderByDesc('qty')->take(8)->get();

        return view('pages.pharmacy-reports', [
            'pharmacy' => $pharmacy,
            'byStatus' => $byStatus,
            'topMedicines' => $topMedicines,
            'deliveredTotal' => $pharmacy->orders()->where('status', 'delivered')->sum('total'),
            'ordersCount' => $pharmacy->orders()->count(),
            'averageOrder' => (float) $pharmacy->orders()->avg('total'),
        ]);
    }
}
