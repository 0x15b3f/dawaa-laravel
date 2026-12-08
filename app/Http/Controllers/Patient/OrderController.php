<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\PharmacyStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with(['pharmacy', 'items'])->latest()->paginate(10);

        return view('pages.patient-orders', ['orders' => $orders]);
    }

    public function create(Request $request)
    {
        $medicine = null;
        if ($request->filled('medicine')) {
            $medicine = Medicine::find($request->query('medicine'));
        }

        return view('pages.patient-new-order', [
            'medicine' => $medicine,
            'pharmacies' => Pharmacy::where('is_open', true)->get(),
            'medicines' => Medicine::orderBy('name_ar')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'pharmacy_id' => ['required', 'exists:pharmacies,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'fulfillment' => ['required', 'in:pickup,delivery'],
            'payment_method' => ['required', 'in:cash,online'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'recipient_phone' => ['nullable', 'regex:/^01[0125][0-9]{8}$/'],
            'recipient_address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'medicine_id' => 'الدواء',
            'pharmacy_id' => 'الصيدلية',
            'quantity' => 'الكمية',
            'fulfillment' => 'طريقة الاستلام',
            'payment_method' => 'طريقة الدفع',
            'recipient_name' => 'اسم المستلم',
            'recipient_phone' => 'رقم المستلم',
            'recipient_address' => 'عنوان التوصيل',
        ]);

        $medicine = Medicine::findOrFail($data['medicine_id']);
        $pharmacy = Pharmacy::findOrFail($data['pharmacy_id']);

        $order = DB::transaction(function () use ($data, $medicine, $pharmacy, $request) {
            $stock = PharmacyStock::where('pharmacy_id', $pharmacy->id)
                ->where('medicine_id', $medicine->id)
                ->lockForUpdate()
                ->first();

            if (! $stock || ! $stock->is_available || $stock->quantity < $data['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'الكمية المطلوبة غير متاحة في هذه الصيدلية حالياً.',
                ]);
            }

            $unitPrice = (float) $stock->price;
            $subtotal = $unitPrice * (int) $data['quantity'];
            $deliveryFee = $data['fulfillment'] === 'delivery' ? (float) $pharmacy->delivery_fee : 0.0;

            $stock->decrement('quantity', (int) $data['quantity']);
            if ($stock->quantity <= 0) {
                $stock->update(['is_available' => false]);
            }

            $order = Order::create([
                'patient_id' => $request->user()->id,
                'pharmacy_id' => $pharmacy->id,
                'fulfillment' => $data['fulfillment'],
                'payment_method' => $data['payment_method'],
                'status' => 'new',
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'recipient_name' => $data['recipient_name'] ?? $request->user()->name,
                'recipient_phone' => $data['recipient_phone'] ?? $request->user()->phone,
                'recipient_address' => $data['recipient_address'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $order->items()->create([
                'medicine_id' => $medicine->id,
                'medicine_name' => $medicine->name_ar,
                'quantity' => (int) $data['quantity'],
                'unit_price' => $unitPrice,
                'line_total' => $subtotal,
            ]);

            $order->history()->create(['status' => 'new', 'note' => 'تم إنشاء الطلب', 'created_by' => $request->user()->id]);

            Notification::create([
                'user_id' => $request->user()->id,
                'title' => 'تم إرسال طلبك إلى ' . $pharmacy->name,
                'body' => 'طلبك #' . $order->code . ' بانتظار مراجعة الصيدلي.',
                'kind' => 'order',
            ]);

            Notification::create([
                'user_id' => $pharmacy->user_id,
                'title' => 'طلب جديد بانتظار المراجعة',
                'body' => 'طلب #' . $order->code . ' من ' . $request->user()->name . '.',
                'kind' => 'order',
            ]);

            return $order;
        });

        return redirect()->route('patient.orders.show', $order)->with('status', 'تم إنشاء الطلب #' . $order->code . ' بنجاح.');
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->patient_id === $request->user()->id, 403);
        $order->load(['pharmacy', 'items.medicine', 'history']);

        return view('pages.patient-order-details', ['order' => $order]);
    }
}
