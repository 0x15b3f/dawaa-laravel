<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(20);

        return view('pages.patient-notifications', [
            'notifications' => $notifications,
            'unreadCount' => $request->user()->notifications()->whereNull('read_at')->count(),
        ]);
    }

    public function readAll(Request $request)
    {
        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('status', 'تم تعليم كل الإشعارات كمقروءة.');
    }
}
